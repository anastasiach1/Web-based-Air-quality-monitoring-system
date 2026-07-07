<?php
session_start();
if (isset($_SESSION['user'])) {
  header('Location: dashboard.php');
  exit;
}

// Αν υπάρχει μήνυμα λάθους από login.php
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!doctype html>
<html lang="el">
<head>
  <meta charset="utf-8">
  <title>Είσοδος</title>
  <style>
    @keyframes bgMove {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    body {
      font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
      margin: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
     background: linear-gradient(135deg, #0c1529, #2b1f55, #5a4dbb, #c9c6ff);



      background-size: 400% 400%;
      animation: bgMove 10s ease infinite;
    }

    .card {
      width: 340px;
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(8px);
      padding: 35px 30px;
      border: 1px solid rgba(255, 255, 255, 0.5);
      border-radius: 15px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
      text-align: center;
    }

    h2 {
      margin-top: 0;
      color: #003366;
      letter-spacing: 0.5px;
    }

    label {
      display: block;
      text-align: left;
      margin-top: 12px;
      font-size: 14px;
      color: #003366;
      font-weight: 600;
    }

    input {
      width: 92%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      transition: all 0.2s ease;
    }

    input:focus {
      border-color: #2193b0;
      box-shadow: 0 0 6px rgba(33, 147, 176, 0.4);
      outline: none;
    }

    .pass-wrapper {
      position: relative;
      width: 100%;
    }

    #togglePass {
      position: absolute;
      right: 20px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      font-size: 14px;
      user-select: none;
      color: #003366;
    }

    button {
      width: 100%;
      margin-top: 22px;
      padding: 10px;
      background: linear-gradient(135deg, #2193b0, #6dd5ed);
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 15px;
      cursor: pointer;
      font-weight: bold;
      transition: all 0.25s ease;
    }

    button:hover {
      background: linear-gradient(135deg, #6dd5ed, #2193b0);
      transform: scale(1.03);
      box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }

    p {
      margin-top: 20px;
      font-size: 14px;
      color: #003366;
    }

    a {
      color: #0066cc;
      text-decoration: none;
      font-weight: bold;
    }

    a:hover {
      text-decoration: underline;
    }

    .error {
      color: red;
      font-size: 14px;
      margin-bottom: 10px;
      background: rgba(255, 255, 255, 0.6);
      border-radius: 6px;
      padding: 6px;
    }
  </style>
</head>
<body>
  <div class="card">
    <h2>Είσοδος</h2>

    <?php if ($error): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="login.php">

      <label>Όνομα χρήστη</label>
      <input name="username" required>

      <label>Κωδικός</label>

      <div class="pass-wrapper">
        <input name="password" id="password" type="password" required>
        <span id="togglePass">show</span>
      </div>

      <button type="submit">Σύνδεση</button>
    </form>

    <p>Δεν έχεις λογαριασμό; <a href="register.php">Φτιάξε έναν τώρα</a></p>
  </div>

  <script>
    document.getElementById("togglePass").addEventListener("click", () => {
      const pass = document.getElementById("password");

      if (pass.type === "password") {
        pass.type = "text";
        document.getElementById("togglePass").textContent = "hide";
      } else {
        pass.type = "password";
        document.getElementById("togglePass").textContent = "show" ;
      }
    });
  </script>
</body>
</html>
