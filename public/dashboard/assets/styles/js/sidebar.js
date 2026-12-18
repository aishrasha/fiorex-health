//###############################################  Highlight active sidebar link ###############################################
document.addEventListener("DOMContentLoaded", function () {
    const currentPage = window.location.pathname.split("/").pop(); // e.g. "dashboard.html"

    document.querySelectorAll(".side_nav_group a").forEach(link => {
        const linkPage = link.getAttribute("href");

        // Skip links like '#' or empty
        if (linkPage && linkPage !== "#") {
            // Compare only file names (ignoring folder path)
            const linkFile = linkPage.split("/").pop();

            if (linkFile === currentPage) {
                link.classList.add("active");
            } else {
                link.classList.remove("active");
            }
        }
    });
});

// ############################################### SIDEBAR CLOSE AND OPEN CODE ###############################################

const sidebar = document.getElementById("sidebar");
// const content = document.getElementById("main-content-section");
const content = document.getElementsByClassName("content");
const overlay = document.getElementById("overlay");
const hamburger = document.getElementById("hamburger");
// Open sidebar (mobile)
hamburger.addEventListener("click", () => {
    if (window.innerWidth < 993) {

        sidebar.classList.add("active");
        overlay.classList.add("show");
    } else {
        sidebar.classList.toggle("ml_-260");
        content?.[0].classList.toggle("ms-0");
    }
});

// Close sidebar when clicking overlay
overlay.addEventListener("click", () => {
    sidebar.classList.remove("active");
    overlay.classList.remove("show");
});


// ############################################### NOTIFICATION PANEL CODE ###############################################
$(document).ready(function () {

    let notifications = [
        {
            icon: "fa-solid fa-box-circle-check",
            title: "Order Dispatch Completed",
            time: "5 min ago"
        },
        {
            icon: "fa-solid fa-vial",
            title: "Lab Sample Successfully Delivered",
            time: "22 min ago"
        },
        {
            icon: "fa-solid fa-temperature-three-quarters",
            title: "Cold-Chain Temperature Alert",
            time: "1 hr ago"
        },
        {
            icon: "fa-solid fa-route",
            title: "New Route Assigned to Driver #23",
            time: "2 hrs ago"
        }
    ];

    function buildNotifications() {
        let html = "";

        notifications.forEach(n => {
            html += `
                <div class="notification-item">
                    <i class="${n.icon} notification-icon"></i>
                    <div>
                        <div class="notification-title">${n.title}</div>
                        <div class="notification-time">${n.time}</div>
                    </div>
                </div>
            `;
        });

        html += `<div class="view-all-btn" id="viewAll">View All Notifications</div>`;
        return html;
    }

    $("#notificationPanel").html(buildNotifications());

    // Toggle panel
    $("#notifyBell").on("click", function (e) {
        e.preventDefault();
        $("#notificationPanel").fadeToggle(150);
    });

    // Close when clicking outside
    $(document).mouseup(function (e) {
        if (!$("#notificationPanel").is(e.target) &&
            $("#notificationPanel").has(e.target).length === 0 &&
            !$("#notifyBell").is(e.target)) {
            $("#notificationPanel").fadeOut(150);
        }
    });

    // Navigate to notifications page
    $(document).on("click", "#viewAll", function () {
        window.location.href = "./notifications.html"; // change your URL
    });

});



// ############################################### LOGOUT BUTTON CODE ###############################################

$(document).on("click", "#logoutConfirmBtn", function () {
    window.location.href = "/index.html"; // Change to your logout route
});
