<!DOCTYPE html>
<html lang="en">
<?php include '../include/head.php'; ?>
<body>

<?php include '../include/side.php'; ?>

<main class="content">
    <h2 style="text-align:center; margin-bottom: 20px;">Send Notification</h2>

    <form id="notifyForm" style="max-width:520px; margin:0 auto; background:#fff; padding:30px; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.08); font-family:sans-serif;">
        <label>Title *</label>
        <input type="text" name="title" placeholder="Enter notification title" required>

        <label>Message *</label>
        <textarea name="message" rows="4" placeholder="Enter your message" required></textarea>

        <label>Type *</label>
        <select name="type" id="typeSelect" required>
            <option value="">-- Select Type --</option>
            <option value="system">System (All Users)</option>
            <option value="message">Message (Individual)</option>
        </select>

        <!-- USER DROPDOWN -->
        <div id="userSelectBox" style="display:none; margin-top:10px;">
            <label>Select User</label>
            <select name="user_id" id="userSelect">
                    <option value="">-- Select User --</option>
            </select>

        </div>

        <label>Link (Optional)</label>
        <input type="text" name="link" placeholder="Optional URL">

        <button type="submit" style="margin-top:15px;">Send Notification</button>
    </form>
</main>

<!-- Toast -->
<div class="toast" id="toast"></div>

<script>
const form       = document.getElementById('notifyForm');
const typeSelect = document.getElementById('typeSelect');
const userBox    = document.getElementById('userSelectBox');
const userSelect = document.getElementById('userSelect');
const toast      = document.getElementById('toast');

/* ================= TOAST ================= */
function showToast(msg, isError = false) {
    toast.textContent = msg;
    toast.style.background = isError ? '#e74c3c' : '#28a745';
    toast.style.display = 'block';
    setTimeout(() => toast.style.display = 'none', 3000);
}

/* ================= LOAD USERS ================= */
async function loadUsers() {
    userSelect.innerHTML = '<option value="">Loading users...</option>';

    try {
        const res = await fetch('../notification/get_users.php');
        if (!res.ok) throw new Error('Fetch failed');

        const users = await res.json();
        userSelect.innerHTML = '<option value="">-- Select User --</option>';

        if (!Array.isArray(users) || users.length === 0) {
            userSelect.innerHTML += '<option value="">No users found</option>';
            return;
        }

        users.forEach(u => {
            const opt = document.createElement('option');
            opt.value = u.user_id;
            opt.textContent = `${u.First_name} ${u.Last_name} (${u.Email})`;
            userSelect.appendChild(opt);
        });

    } catch (err) {
        console.error(err);
        userSelect.innerHTML = '<option value="">Failed to load users</option>';
        showToast('Failed to load users', true);
    }
}

/* ================= TYPE CHANGE ================= */
typeSelect.addEventListener('change', () => {
    if (typeSelect.value === 'message') {
        userBox.style.display = 'block';
        loadUsers();
    } else {
        userBox.style.display = 'none';
        userSelect.value = '';
    }
});

/* ================= FORM SUBMIT ================= */
form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const type = typeSelect.value;
    const user = userSelect.value;

    // ✅ FRONTEND VALIDATION
    if (type === 'message' && !user) {
        showToast('Please select a user', true);
        return;
    }

    const formData = new FormData(form);

    try {
        const res = await fetch('../notification/send_notifications.php', {
            method: 'POST',
            body: formData
        });

        if (!res.ok) throw new Error('Server error');

        const data = await res.json();

        if (data.success) {
            showToast(data.message || 'Notification sent');
            form.reset();
            userBox.style.display = 'none';
        } else {
            showToast(data.message || 'Failed to send', true);
        }

    } catch (err) {
        console.error(err);
        showToast('Server error', true);
    }
});
</script>


</body>
</html>
