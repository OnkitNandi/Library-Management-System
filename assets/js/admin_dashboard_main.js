// PHP se aaya hua data yahan receive karein
const fullname = window.USER_DATA?.fullname || "Admin";
const username = window.USER_DATA?.username || "admin";

// Upar "Welcome," ke baad full name dikhana hai
const nameEl = document.getElementById("nameDisplay");
if (nameEl) nameEl.textContent = fullname;

// Sidebar mein username dikhana hai
const userEl = document.getElementById("usernameDisplay");
if (userEl) userEl.textContent = username;

// Iframe loader function
function loadIframe(page) {
    const iframe = document.getElementById("subContent");
    if (iframe) iframe.src = page;
}

function loadHome() {
    const content = `
    <div class="cards">
      <div class="card" onclick="loadIframe('modules/total_book.php')">Total Books</div>
      <div class="card" onclick="loadIframe('modules/total_member.php')">Total Members</div>
      <div class="card" onclick="loadIframe('modules/issued_book.php')">Issued Books</div>
      <div class="card" onclick="loadIframe('modules/alert.php')">Send Alert</div>
    </div>
    <br>
    <hr>
    <iframe id="subContent" style="margin-top:0px; width:100%; height:450px; border:none;"></iframe>
  `;
    document.getElementById("contentArea").innerHTML = content;
}

function loadBooks() {
    const content = `
    <div class="cards">
      <div class="card" onclick="loadIframe('modules/add_book.php')">Add New</div>
      <div class="card" onclick="loadIframe('modules/view_book.php')">Search/View</div>
      <div class="card" onclick="loadIframe('modules/update_book.php')">Update Book Details</div>
      <div class="card" onclick="loadIframe('modules/view_alert.php')">Requested Books</div>
    </div>
    <br>
    <hr>
    <iframe id="subContent" style="margin-top:0px; width:100%; height:450px; border:none;"></iframe>
  `;
    document.getElementById("contentArea").innerHTML = content;
}

function loadMembers() {
    const content = `
    <div class="cards">
      <div class="card" onclick="loadIframe('modules/add_member.php')">Add Member</div>
      <div class="card" onclick="loadIframe('modules/view_member.php')">View Members</div>
      <div class="card" onclick="loadIframe('modules/delete_member.php')">Delete Member</div>
    </div>
    <br>
    <hr>
    <iframe id="subContent" style="margin-top:0px; width:100%; height:450px; border:none;"></iframe>
  `;
    document.getElementById("contentArea").innerHTML = content;
}

function loadIssueReturn() {
    const content = `
    <div class="cards">
      <div class="card" onclick="loadIframe('modules/issue_book.php')">Issue Book</div>
      <div class="card" onclick="loadIframe('modules/return_book.php')">Return Book</div>
      <div class="card" onclick="loadIframe('modules/book_history.php')">History</div>
    </div>
    <br>
    <hr>
    <iframe id="subContent" style="margin-top:0px; width:100%; height:450px; border:none;"></iframe>
  `;
    document.getElementById("contentArea").innerHTML = content;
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
    document.getElementById("contentArea").innerHTML = content;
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
    document.getElementById("contentArea").innerHTML = content;
}

// Initial load
loadHome();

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

// Security & DevTools block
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

// Live Timer
let seconds = 0, minutes = 0, hours = 0;
function pad(n) { return n < 10 ? "0" + n : n; }

function updateTimer() {
    seconds++;
    if (seconds >= 60) { seconds = 0; minutes++; }
    if (minutes >= 60) { minutes = 0; hours++; }

    const timerEl = document.getElementById("liveTimer");
    if (timerEl) {
        timerEl.textContent = pad(hours) + ":" + pad(minutes) + ":" + pad(seconds);
    }
}
setInterval(updateTimer, 1000);

// Prevent Back Navigation
window.history.pushState(null, "", window.location.href);
window.onpopstate = function() {
    window.history.pushState(null, "", window.location.href);
    alert("Back navigation is disabled!");
};

// Logout Confirmation (SweetAlert2)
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