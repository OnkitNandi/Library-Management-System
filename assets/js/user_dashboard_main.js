const fullname = window.USER_DATA?.fullname || "";
const username = window.USER_DATA?.username || "";

// Upar "Welcome," ke baad full name dikhana hai
const nameDisplay = document.getElementById("nameDisplay");
if (nameDisplay) nameDisplay.textContent = fullname;

// Sidebar mein username dikhana hai
const usernameDisplay = document.getElementById("usernameDisplay");
if (usernameDisplay) usernameDisplay.textContent = username;

// Iframe loader function
function loadIframe(page) {
    const subContent = document.getElementById("subContent");
    if (subContent) subContent.src = page;
}

function loadHome() {
    const content = `
        <div class="cards">
          <div class="card" onclick="loadIframe('modules/total_book.php')">Total Books</div>
          <div class="card" onclick="loadIframe('modules/issued_book.php')">Issued Books</div>
          <div class="card" onclick="loadIframe('modules/alert.php')">View Alerts</div>
        </div>
        <br>
        <hr>
        <iframe id="subContent" style="margin-top:0px; width:100%; height:450px; border:none;"></iframe>
    `;
    const contentArea = document.getElementById("contentArea");
    if (contentArea) contentArea.innerHTML = content;
}

function loadBooks() {
    const content = `
        <div class="cards">
          <div class="card" onclick="loadIframe('modules/view_book.php')">Search/View</div>
          <div class="card" onclick="loadIframe('modules/request_a_book.php')">Request a Book</div>
          <div class="card" onclick="loadIframe('modules/request_a_book_status.php')">Request Book Status</div>
        </div>
        <br>
        <hr>
        <iframe id="subContent" style="margin-top:0px; width:100%; height:450px; border:none;"></iframe>
    `;
    const contentArea = document.getElementById("contentArea");
    if (contentArea) contentArea.innerHTML = content;
}

function loadFinePenalties() {
    const content = `
        <div class="cards">
          <div class="card" onclick="loadIframe('modules/calculate_fine.php')">Calculate Fine</div>
          <div class="card" onclick="loadIframe('modules/fine_history.php')">Fine History</div>
        </div>
        <br>
        <hr>
        <iframe id="subContent" style="margin-top:0px; width:100%; height:450px; border:none;"></iframe>
    `;
    const contentArea = document.getElementById("contentArea");
    if (contentArea) contentArea.innerHTML = content;
}

function loadHelpSupport() {
    const content = `
        <div class="cards">
          <div class="card" onclick="loadIframe('modules/how_to_use_library.php')">How To use Library</div>
          <div class="card" onclick="loadIframe('modules/contact.php')">Contact</div>
        </div>
        <br>
        <hr>
        <iframe id="subContent" style="margin-top:0px; width:100%; height:450px; border:none;"></iframe>
    `;
    const contentArea = document.getElementById("contentArea");
    if (contentArea) contentArea.innerHTML = content;
}

loadHome();

// Sidebar active state handle
const sidebarLinks = document.querySelectorAll(".sidebar a");
if (sidebarLinks.length > 0) {
    sidebarLinks[0].classList.add("active");

    sidebarLinks.forEach(link => {
        link.addEventListener("click", function() {
            sidebarLinks.forEach(l => l.classList.remove("active"));
            this.classList.add("active");
        });
    });
}

document.addEventListener("contextmenu", (e) => e.preventDefault());

document.addEventListener("keydown", (e) => {
    if (
        e.key === "F12" ||
        (e.ctrlKey && e.shiftKey && ["I", "J", "C"].includes(e.key.toUpperCase())) ||
        (e.ctrlKey && ["U", "S"].includes(e.key.toUpperCase()))
    ) {
        e.preventDefault();
        alert("This action is disabled!");
    }
});

let seconds = 0;
let minutes = 0;
let hours = 0;

function pad(n) {
    return n < 10 ? "0" + n : n;
}

function updateTimer() {
    seconds++;
    if (seconds >= 60) {
        seconds = 0;
        minutes++;
    }
    if (minutes >= 60) {
        minutes = 0;
        hours++;
    }

    const liveTimer = document.getElementById("liveTimer");
    if (liveTimer) {
        liveTimer.textContent = pad(hours) + ":" + pad(minutes) + ":" + pad(seconds);
    }
}
setInterval(updateTimer, 1000);

function preventBack() {
    window.history.pushState(null, "", window.location.href);
    window.onpopstate = function() {
        window.history.pushState(null, "", window.location.href);
        alert("Back navigation is disabled!");
    };
}

window.onload = preventBack;

function loadPage(url) {
    fetch(url)
        .then((response) => {
            if (!response.ok) throw new Error("Network response was not ok");
            return response.text();
        })
        .then((html) => {
            const subContent = document.getElementById("subContent");
            if (subContent) subContent.innerHTML = html;
        })
        .catch((error) => {
            const subContent = document.getElementById("subContent");
            if (subContent) subContent.innerHTML = "<p>Error loading page.</p>";
            console.error("Error:", error);
        });
}

// Logout Button pe SweetAlert2 ka confirmation dialog lagana
const logoutBtn = document.getElementById('logoutBtn');
if (logoutBtn) {
    logoutBtn.onclick = function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Confirm Logout',
            text: 'Are you sure you want to logout?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#aaa',
            confirmButtonText: 'Yes, Logout',
            cancelButtonText: 'Cancel',
            backdrop: true,
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '../logout.php';
            }
        });
    };
}