document.addEventListener('DOMContentLoaded', () => {

    // ---------- ELEMENTS ----------
    const notificationBtn = document.getElementById('notificationBtn');
    const notificationDropdown = document.getElementById('notificationDropdown');
    const notificationList = document.getElementById('notificationList');
    const notificationCount = document.getElementById('notificationCount');
    const markAllReadBtn = document.getElementById('markAllRead');
    const notificationSound = document.getElementById('notificationSound');

    let lastUnreadCount = 0;
    let isFirstLoad = true;

    // ---------- TOAST ----------
    function showToast(msg, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.textContent = msg;
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.classList.add('fade');
            setTimeout(() => toast.remove(), 500);
        }, 3000);
    }

    // ---------- CUSTOM CONFIRM MODAL ----------
    function customConfirm(message) {
        return new Promise(resolve => {
            let modal = document.getElementById('confirmModal');
            if (!modal) {
                modal = document.createElement('div');
                modal.id = 'confirmModal';
                modal.className = 'modal';
                modal.innerHTML = `
                    <div class="modal-content">
                        <p id="confirmMessage">${message}</p>
                        <div class="modal-buttons">
                            <button id="confirmOk">OK</button>
                            <button id="confirmCancel">Cancel</button>
                        </div>
                    </div>`;
                document.body.appendChild(modal);
            }

            const confirmMsg = modal.querySelector('#confirmMessage');
            const okBtn = modal.querySelector('#confirmOk');
            const cancelBtn = modal.querySelector('#confirmCancel');

            confirmMsg.textContent = message;
            modal.style.display = 'flex';

            const cleanUp = () => {
                modal.style.display = 'none';
                okBtn.onclick = null;
                cancelBtn.onclick = null;
            };

            okBtn.onclick = () => { cleanUp(); resolve(true); };
            cancelBtn.onclick = () => { cleanUp(); resolve(false); };
        });
    }

    // ---------- LOAD NOTIFICATIONS ----------
    async function loadNotifications() {
        try {
            const res = await fetch('../notification/fetch_notifications.php');
            if (!res.ok) throw new Error('Network error');

            const data = await res.json();

            notificationList.innerHTML = '';

            // Update unread count badge
            const unreadCount = data.unread || 0;
            notificationCount.textContent = unreadCount;
            notificationCount.style.display = unreadCount > 0 ? 'inline-block' : 'none';

            // Ring bell and shake if new unread messages
            if (!isFirstLoad && unreadCount > lastUnreadCount) {
                notificationBtn.classList.add('shake');
                if (notificationSound) {
                    notificationSound.currentTime = 0;
                    notificationSound.play().catch(() => {});
                }
                setTimeout(() => notificationBtn.classList.remove('shake'), 800);
            }

            lastUnreadCount = unreadCount;
            isFirstLoad = false;

            // Render notifications
            if (!data.notifications || data.notifications.length === 0) {
                notificationList.innerHTML = '<li class="empty">No notifications</li>';
                return;
            }

            data.notifications.forEach(n => {
                const li = document.createElement('li');
                if (!n.is_read) li.classList.add('unread');
                const notifId = parseInt(n.id);

                li.innerHTML = `
                    <div class="notification-message" style="flex-grow:1; cursor:pointer;">
                        <i class="fas fa-info-circle"></i> ${n.message} 
                        <span style="margin-left:auto;font-size:10px;color:#999;">${n.time}</span>
                    </div>
                    <i class="fas fa-trash delete-btn" style="cursor:pointer;"></i>
                `;

                // Mark individual notification as read
                li.querySelector('.notification-message').addEventListener('click', () => {
                    if (!n.is_read) {
                        n.is_read = true;
                        li.classList.remove('unread');
                        notificationCount.textContent = Math.max(0, parseInt(notificationCount.textContent) - 1);
                        markAsRead(notifId);
                    }
                });

                // Delete notification with confirm
                li.querySelector('.delete-btn').addEventListener('click', async e => {
                    e.stopPropagation();
                    const confirmed = await customConfirm("Are you sure you want to delete this notification?");
                    if (!confirmed) return;

                    fetch(`../notification/delete_notification.php?id=${notifId}`)
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                loadNotifications();
                                showToast(data.message || "Deleted successfully", 'success');
                            } else {
                                showToast(data.error || "Error deleting", 'error');
                            }
                        })
                        .catch(() => showToast("Something went wrong!", 'error'));
                });

                notificationList.appendChild(li);
            });

        } catch (err) {
            console.error('Failed to load notifications:', err);
            notificationList.innerHTML = '<li class="empty">Error loading notifications</li>';
        }
    }

    // ---------- MARK AS READ ----------
    function markAsRead(id) {
        fetch(`../notification/mark_read.php?id=${id}`)
            .then(res => res.json())
            .then(data => {
                if (!data.success) console.error('Mark as read failed:', data.error);
            })
            .catch(err => console.error(err));
    }

    // ---------- MARK ALL AS READ ----------
    markAllReadBtn.addEventListener('click', () => {
        fetch('../notification/mark_all_read.php')
            .then(res => res.json())
            .then(() => loadNotifications())
            .catch(err => console.error(err));
    });

    // ---------- TOGGLE DROPDOWN ----------
    notificationBtn.addEventListener('click', e => {
        e.stopPropagation();
        notificationDropdown.style.display = notificationDropdown.style.display === 'block' ? 'none' : 'block';
        loadNotifications();
    });

    document.addEventListener('click', e => {
        if (!notificationBtn.contains(e.target) && !notificationDropdown.contains(e.target)) {
            notificationDropdown.style.display = 'none';
        }
    });

    // ---------- AUTO REFRESH ----------
    loadNotifications();
    setInterval(loadNotifications, 15000); // refresh every 15s
});
