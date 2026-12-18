<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
  header("Location: ../../login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Library Fine Calculator</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    :root{
      --bg1:#e0f7fa;
      --bg2:#f1f8e9;
      --primary:#4caf50;
      --primary-dark:#43a047;
      --text:#333;
      --muted:#444;
      --border:#ccc;
    }
    *{box-sizing:border-box}
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, var(--bg1), var(--bg2));
      min-height: 100vh;
      margin: 0;
      display: flex;
      align-items: flex-start;
      justify-content: center;
      padding: 24px;
    }
    .box {
      background: #fff;
      padding: 28px;
      border-radius: 16px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
      width: 420px;
      border: 1px solid rgba(0,0,0,0.04);
    }
    .box h2 {
      margin: 0 0 18px;
      font-size: 24px;
      color: var(--text);
      text-align: center;
    }
    label {
      display: block;
      margin: 12px 0 6px;
      font-weight: 600;
      color: var(--muted);
      font-size: 14px;
    }
    input, select {
      width: 100%;
      padding: 11px 12px;
      margin-bottom: 14px;
      border: 1px solid var(--border);
      border-radius: 10px;
      font-size: 15px;
      transition: 0.2s border, 0.2s box-shadow;
      background: #fff;
    }
    input:focus, select:focus {
      border-color: var(--primary);
      outline: none;
      box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.15);
    }
    .row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }
    .hint {
      margin-top: -8px;
      margin-bottom: 12px;
      font-size: 12px;
      color: #666;
    }
    .hidden{display:none}
    button {
      width: 100%;
      padding: 12px;
      font-size: 16px;
      border: none;
      border-radius: 10px;
      background: var(--primary);
      color: white;
      cursor: pointer;
      font-weight: 700;
      transition: background 0.2s, transform 0.02s;
    }
    button:hover { background: var(--primary-dark); }
    button:active { transform: translateY(1px); }
  </style>
</head>
<body>
  <div class="box">
    <h2>📚 Library Fine Calculator</h2>

    <label for="issueDate">Issue Date</label>
    <input type="date" id="issueDate" required placeholder="dd/mm/yyyy">

    <div class="row">
      <div>
        <label for="returnDate">Book Submit Date</label>
        <input type="date" id="returnDate" required>
      </div>
      <div>
        <label for="books">No. of Books</label>
        <input type="number" id="books" min="1" value="1" required>
      </div>
    </div>

    <label for="duration">Duration</label>
    <select id="duration" required>
      <option value="7">7 Days</option>
      <option value="14">14 Days</option>
      <option value="semester">Semester</option>
    </select>
    <div id="semWrap" class="hidden">
      <label for="semesterEnd">Semester End Date</label>
      <input type="date" id="semesterEnd">
      <div class="hint">Semester plan me due date = Semester End Date hota hai.</div>
    </div>

    <button onclick="calculateFine()">Calculate Fine</button>
  </div>

  <script>
    const durationEl = document.getElementById('duration');
    const semWrap = document.getElementById('semWrap');
    const semesterEndEl = document.getElementById('semesterEnd');

    // Show/Hide Semester End Date based on selection
    durationEl.addEventListener('change', () => {
      if (durationEl.value === 'semester') {
        semWrap.classList.remove('hidden');
        semesterEndEl.setAttribute('required', 'required');
      } else {
        semWrap.classList.add('hidden');
        semesterEndEl.removeAttribute('required');
        semesterEndEl.value = '';
      }
    });

    // Helper: normalize dates to noon to avoid timezone edge cases
    function toNoon(date) {
      const d = new Date(date);
      d.setHours(12,0,0,0);
      return d;
    }

    function daysBetween(a, b) {
      const MS = 1000 * 60 * 60 * 24;
      return Math.ceil((b - a) / MS);
    }

    function addDays(date, n) {
      const d = new Date(date);
      d.setDate(d.getDate() + n);
      return d;
    }

    function fmt(d) {
      return d.toISOString().slice(0,10);
    }

    function calculateFine() {
      const issueVal = document.getElementById("issueDate").value;
      const returnVal = document.getElementById("returnDate").value;
      const booksVal = parseInt(document.getElementById("books").value, 10);
      const plan = durationEl.value;

      // Basic validations
      if (!issueVal || !returnVal || isNaN(booksVal) || booksVal <= 0) {
        Swal.fire({ icon: 'warning', title: 'Incomplete Data', text: 'Please fill all fields correctly!' });
        return;
      }
      if (plan === 'semester' && !semesterEndEl.value) {
        Swal.fire({ icon: 'warning', title: 'Semester End Date Needed', text: 'Please provide the semester end date.' });
        return;
      }

      const issueDate = toNoon(issueVal);
      const submitDate = toNoon(returnVal);

      if (submitDate < issueDate) {
        Swal.fire({ icon: 'error', title: 'Invalid Dates', text: 'Submit date cannot be before issue date!' });
        return;
      }

      // Calculate due date based on plan
      let dueDate;
      if (plan === '7') {
        dueDate = addDays(issueDate, 7);
      } else if (plan === '14') {
        dueDate = addDays(issueDate, 14);
      } else {
        const semEnd = toNoon(semesterEndEl.value);
        // Semester end must be on/after issue date
        if (semEnd < issueDate) {
          Swal.fire({ icon: 'error', title: 'Invalid Semester End', text: 'Semester end date cannot be before issue date.' });
          return;
        }
        dueDate = semEnd;
      }

      // Totals
      const totalDaysHeld = daysBetween(issueDate, submitDate); // inclusive-ish via ceil
      const overdueDays = Math.max(0, daysBetween(dueDate, submitDate));

      const fine = overdueDays * booksVal * 1; // ₹1 per book per extra day

      // Nicely formatted output
      let planText = (plan === '7') ? '7 Days' : (plan === '14') ? '14 Days' : 'Semester';
      Swal.fire({
        icon: fine > 0 ? 'info' : 'success',
        title: 'Fine Calculation',
        html: `
          <div style="text-align:left; line-height:1.6">
            <b>Plan:</b> ${planText}<br>
            <b>Issue Date:</b> ${fmt(issueDate)}<br>
            <b>Due Date:</b> ${fmt(dueDate)}<br>
            <b>Submit Date:</b> ${fmt(submitDate)}<br>
            <b>Held (days):</b> ${totalDaysHeld}<br>
            <b>Overdue (days):</b> ${overdueDays}<br>
            <b>Books:</b> ${booksVal}<br>
            <hr style="border:none;border-top:1px solid #eee">
            <b>Fine:</b> ₹${fine}
          </div>
        `
      });
    }
  </script>
</body>
</html>
