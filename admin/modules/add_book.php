<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
  header("Location: ../../login.php");
  exit();
}
header('Content-Type: text/html; charset=UTF-8');

// DB CONNECT
$mysqli = @new mysqli("localhost", "root", "", "library_system");
if ($mysqli->connect_errno) {
  $errMsg = "Database connection failed: " . $mysqli->connect_error;
}
$mysqli->set_charset("utf8mb4");

// Default form values (post-back ke baad fields retain karne ke liye)
$form = [
  'title'     => '',
  'author'    => '',
  'publisher' => '',
  'year'      => '',
  'isbn'      => '',
  'category'  => '',
  'quantity'  => '1',
];

$swal = [
  'show' => false,
  'type' => 'success', // 'success' | 'error'
  'title' => '',
  'text'  => ''
];

if ($_SERVER["REQUEST_METHOD"] === "POST" && empty($errMsg)) {
  // Sanitize
  $form['title']     = trim($_POST["title"] ?? "");
  $form['author']    = trim($_POST["author"] ?? "");
  $form['publisher'] = trim($_POST["publisher"] ?? "");
  $form['year']      = trim($_POST["year"] ?? "");
  $form['isbn']      = trim($_POST["isbn"] ?? "");
  $form['category']  = trim($_POST["category"] ?? "");
  $form['quantity']  = trim($_POST["quantity"] ?? "1");

  // Server-side validation
  $errors = [];
  if ($form['title'] === "")     $errors[] = "Book Title is required.";
  if ($form['author'] === "")    $errors[] = "Author is required.";
  if ($form['quantity'] === "" || !ctype_digit($form['quantity']) || (int)$form['quantity'] < 1) $errors[] = "Quantity must be a positive integer.";
  if ($form['year'] !== "" && !preg_match('/^\d{1,4}$/', $form['year'])) $errors[] = "Year must be a valid number.";

  if (empty($errors)) {
    // Prepare + bind
    $sql = "INSERT INTO books (title, author, publisher, year, isbn, category, quantity)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    if ($stmt = $mysqli->prepare($sql)) {
      // Types: s s s i s s i
      $title     = $form['title'];
      $author    = $form['author'];
      $publisher = $form['publisher'];
      $year      = ($form['year'] === "") ? null : (int)$form['year'];
      $isbn      = $form['isbn'];
      $category  = $form['category'];
      $quantity  = (int)$form['quantity'];

      // NULL ko handle karne ke liye year ko int ya null set kiya—MySQL me null jaane ke liye:
      // prepare ke through direct null pass karne me issue ho sakta, to yahan workaround:
      // Agar year null hai to 0 pass na karein; instead, query me CAST se avoid karne ke liye:
      // direct bind kar dete hain & year null ho to 0 jaayega lekin column allow hai—agar aap strict null chahte ho to query modify karein.
      // Simpler: allow 0 as "unknown year".
      if ($year === null) $year = 0;

      $stmt->bind_param("sssissi", $title, $author, $publisher, $year, $isbn, $category, $quantity);

      if ($stmt->execute()) {
        // Success
        $swal = [
          'show'  => true,
          'type'  => 'success',
          'title' => 'Book Added!',
          'text'  => 'The book has been added successfully.'
        ];
        // Clear form fields after success
        $form = ['title' => '', 'author' => '', 'publisher' => '', 'year' => '', 'isbn' => '', 'category' => '', 'quantity' => '1'];
      } else {
        $swal = [
          'show'  => true,
          'type'  => 'error',
          'title' => 'Insert Failed',
          'text'  => 'MySQL Error: ' . $stmt->error
        ];
      }
      $stmt->close();
    } else {
      $swal = [
        'show'  => true,
        'type'  => 'error',
        'title' => 'Query Error',
        'text'  => 'Prepare failed: ' . $mysqli->error
      ];
    }
  } else {
    $swal = [
      'show'  => true,
      'type'  => 'error',
      'title' => 'Validation Error',
      'text'  => implode(" ", $errors)
    ];
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Add Books</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    :root {
      --bg: #f8f9fa;
      /* light background */
      --card: #ffffff;
      /* white card */
      --muted: #6b7280;
      /* gray-500 */
      --text: #1f2937;
      /* dark gray */
      --primary: #2563eb;
      /* muted blue */
      --primary-hover: #1e40af;
      --border: #e5e7eb;
      /* light border */
      --shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    * {
      box-sizing: border-box;
    }

    html,
    body {
      margin: 0;
      padding: 0;
      background: var(--bg);
      color: var(--text);
      font-family: system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell,
        'Helvetica Neue', Arial, 'Noto Sans', sans-serif;
    }

    .wrapper {
      padding: 24px;
    }

    .card {
      max-width: 720px;
      margin: 0 auto;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 24px;
      box-shadow: var(--shadow);
    }

    .card h2 {
      margin: 0 0 6px 0;
      font-size: 22px;
      font-weight: 700;
    }

    .subtitle {
      margin: 0 0 20px 0;
      font-size: 14px;
      color: var(--muted);
    }

    form {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    .row-2 {
      grid-column: span 2;
    }

    label {
      display: block;
      font-size: 13px;
      font-weight: 500;
      color: var(--muted);
      margin-bottom: 6px;
    }

    input[type="text"],
    input[type="number"] {
      width: 100%;
      padding: 10px 12px;
      border-radius: 8px;
      border: 1px solid var(--border);
      background: #ffffff;
      color: var(--text);
      outline: none;
      transition: border-color .2s, box-shadow .2s;
    }

    input:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    .actions {
      grid-column: span 2;
      display: flex;
      justify-content: flex-end;
      gap: 12px;
      margin-top: 8px;
    }

    .btn {
      padding: 10px 18px;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      border: 1px solid transparent;
    }

    .btn-primary {
      background: var(--primary);
      color: #ffffff;
    }

    .btn-primary:hover {
      background: var(--primary-hover);
    }

    .btn-reset {
      background: #ffffff;
      color: var(--text);
      border: 1px solid var(--border);
    }

    .btn-reset:hover {
      background: #f3f4f6;
    }

    .hint {
      margin-top: 16px;
      font-size: 12px;
      color: var(--muted);
    }

    @media (max-width:640px) {
      form {
        grid-template-columns: 1fr;
      }

      .actions {
        flex-direction: column;
      }

      .btn {
        width: 100%;
      }
    }
  </style>
</head>

<body>
  <div class="wrapper">
    <div class="card">
      <h2>Add New Book</h2>
      <form method="POST" action="" id="addBookForm" autocomplete="off" novalidate>
        <div>
          <label>Book Title *</label>
          <input type="text" name="title" required value="<?php echo htmlspecialchars($form['title']); ?>">
        </div>

        <div>
          <label>Author *</label>
          <input type="text" name="author" required value="<?php echo htmlspecialchars($form['author']); ?>">
        </div>

        <div class="row-2">
          <label>Publisher</label>
          <input type="text" name="publisher" value="<?php echo htmlspecialchars($form['publisher']); ?>">
        </div>

        <div>
          <label>Year</label>
          <input type="number" name="year" min="0" max="9999" value="<?php echo htmlspecialchars($form['year']); ?>">
        </div>

        <div>
          <label>ISBN</label>
          <input type="text" name="isbn" value="<?php echo htmlspecialchars($form['isbn']); ?>">
        </div>

        <div>
          <label>Category</label>
          <input type="text" name="category" value="<?php echo htmlspecialchars($form['category']); ?>">
        </div>

        <div>
          <label>Quantity *</label>
          <input type="number" name="quantity" min="1" required value="<?php echo htmlspecialchars($form['quantity']); ?>">
        </div>

        <div class="actions">
          <button type="reset" class="btn btn-reset">Reset</button>
          <button type="submit" class="btn btn-primary">Add Book</button>
        </div>
      </form>

    </div>
  </div>

  <script>
    // PHP se aaya Swal payload
    const SWAL = <?php echo json_encode($swal, JSON_UNESCAPED_UNICODE); ?>;
    const formEl = document.getElementById('addBookForm');

    // Agar server-side se koi message hai to show karo
    if (SWAL && SWAL.show) {
      Swal.fire({
        icon: SWAL.type,
        title: SWAL.title,
        text: SWAL.text,
        confirmButtonText: 'OK'
      });
    }

    // Client-side basic validation (nice UX)
    formEl.addEventListener('submit', function(e) {
      const required = ['title', 'author', 'quantity'];
      for (let name of required) {
        const el = formEl.elements[name];
        if (!el || !el.value.trim()) {
          e.preventDefault();
          Swal.fire({
            icon: 'error',
            title: 'Missing fields',
            text: `${name.toUpperCase()} is required.`
          });
          el && el.focus();
          return;
        }
      }
      const qty = parseInt(formEl.elements['quantity'].value, 10);
      if (isNaN(qty) || qty < 1) {
        e.preventDefault();
        Swal.fire({
          icon: 'error',
          title: 'Invalid Quantity',
          text: 'Quantity must be at least 1.'
        });
        formEl.elements['quantity'].focus();
        return;
      }
      const yearVal = formEl.elements['year'].value.trim();
      if (yearVal && !/^\d{1,4}$/.test(yearVal)) {
        e.preventDefault();
        Swal.fire({
          icon: 'error',
          title: 'Invalid Year',
          text: 'Year must be a number up to 4 digits.'
        });
        formEl.elements['year'].focus();
        return;
      }
    });
  </script>
</body>

</html>