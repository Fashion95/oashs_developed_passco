document.addEventListener('DOMContentLoaded', () => {

    /* ---------- ELEMENTS ---------- */
    const searchInput        = document.getElementById('userSearch');
    const tableBody          = document.getElementById('userTableBody');
    const selectedUserInput  = document.getElementById('selectedUserId');
    const sendBtn            = document.getElementById('sendNotificationBtn');
    const titleInput         = document.getElementById('notifTitle');
    const messageInput       = document.getElementById('notifMessage');
    const toastContainer     = document.getElementById('toastContainer');

    if (!tableBody || !sendBtn) {
        console.error('Required DOM elements missing');
        return;
    }

    /* ---------- TOAST ---------- */
    function showToast(message, type = 'success') {
        if (!toastContainer) return;

        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.textContent = message;

        toastContainer.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('fade');
            setTimeout(() => toast.remove(), 500);
        }, 3000);
    }

    /* ---------- LOAD USERS ---------- */
    async function loadUsers(search = '') {
        try {
            tableBody.innerHTML = `<tr><td colspan="3">Loading...</td></tr>`;

            const res = await fetch(
                `../notification/get_users.php?search=${encodeURIComponent(search)}`
            );

            if (!res.ok) throw new Error('Network error');

            const users = await res.json();
            tableBody.innerHTML = '';

            if (!Array.isArray(users) || users.length === 0) {
                tableBody.innerHTML = `<tr><td colspan="3">No users found</td></tr>`;
                return;
            }

            users.forEach(user => {
                const tr = document.createElement('tr');

                tr.innerHTML = `
                    <td>
                        <input type="radio" name="userSelect" value="${user.user_id}">
                    </td>
                    <td>${user.First_name} ${user.Last_name}</td>
                    <td>${user.Email}</td>
                `;

                tr.querySelector('input').addEventListener('change', () => {
                    selectedUserInput.value = user.user_id;
                });

                tableBody.appendChild(tr);
            });

        } catch (err) {
            console.error(err);
            tableBody.innerHTML =
                `<tr><td colspan="3">Failed to load users</td></tr>`;
        }
    }

    loadUsers();

    /* ---------- SEARCH ---------- */
    if (searchInput) {
        searchInput.addEventListener('input', () => {
            loadUsers(searchInput.value.trim());
        });
    }

    /* ---------- SEND NOTIFICATION ---------- */
    sendBtn.addEventListener('click', async () => {

        const user_id = selectedUserInput.value;
        const title   = titleInput.value.trim();
        const message = messageInput.value.trim();

        if (!user_id) {
            showToast('Please select a user', 'error');
            return;
        }

        if (!title || !message) {
            showToast('Title and message are required', 'error');
            return;
        }

        sendBtn.disabled = true;
        sendBtn.textContent = 'Sending...';

        const formData = new FormData();
        formData.append('user_id', user_id);
        formData.append('title', title);
        formData.append('message', message);
        formData.append('type', 'message');

        try {
            const res = await fetch(
                '../notification/send_notifications.php',
                { method: 'POST', body: formData }
            );

            if (!res.ok) throw new Error('Server error');

            const data = await res.json();

            if (data.success) {
                showToast(data.message || 'Notification sent');
                titleInput.value = '';
                messageInput.value = '';
                selectedUserInput.value = '';

                // Clear selected radio
                document
                    .querySelectorAll('input[name="userSelect"]')
                    .forEach(r => r.checked = false);
            } else {
                showToast(data.message || 'Failed to send', 'error');
            }

        } catch (err) {
            console.error(err);
            showToast('Server error', 'error');
        } finally {
            sendBtn.disabled = false;
            sendBtn.textContent = 'Send Notification';
        }
    });

});
