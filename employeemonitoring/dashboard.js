let arrow = document.querySelectorAll(".arrow");
console.log("dashboard is running");
for (var i = 0; i < arrow.length; i++) {
    arrow[i].addEventListener("click", (e) => {
        let arrowParent = e.target.parentElement.parentElement; //selecting main parent of arrow
        arrowParent.classList.toggle("showMenu");
    });
}
let sidebar = document.querySelector(".sidebar");
let sidebarBtn = document.querySelector(".bx-menu");
console.log(sidebarBtn);
sidebarBtn.addEventListener("click", () => {
    sidebar.classList.toggle("close");
});
const notificationDropdown = document.getElementById('notificationDropdown');
const notificationList = document.getElementById('notificationList');

notificationDropdown.addEventListener('click', async () => {
    try {
        const response = await fetch('fetch_notifications.php');
        const notifications = await response.json();

        notificationList.innerHTML = '';
        if (notifications.length === 0) {

            notificationList.innerHTML = '<li class="dropdown-item">No new notifications</li>';
        } else {
            console.log(notifications, "these are the notificatons");
            notifications.forEach(notification => {
                const li = document.createElement('li');
                li.className = 'dropdown-item';
                li.textContent = notification.message;
                notificationList.appendChild(li);
            });
        }

    } catch (error) {
        console.log("Error", error);
    }
});

const logoutBtn = document.getElementById('logoutBtnEmployee');
logoutBtn.addEventListener('click', () => {
    console.log("event listener was called");
    fetch('logout.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'index.php';
            }
        });
});