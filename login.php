<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Έλεγχος για κενά πεδία
    if ($username === '' || $password === '') {
        $_SESSION['login_error'] = "Συμπλήρωσε και το όνομα χρήστη και τον κωδικό.";
        header('Location: index.php');
        exit;
    }

    // Αναζήτηση χρήστη στη βάση
    $stmt = $pdo->prepare("SELECT username, password FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Αν ο χρήστης δεν υπάρχει
    if (!$user) {
        $_SESSION['login_error'] = "Λάθος όνομα χρήστη ή κωδικός!!!";
        header('Location: index.php');
        exit;
    }

    $db_pass = $user['password'];
    $valid = false;

    // Αν ο κωδικός είναι hashed (νέος)
    if (str_starts_with($db_pass, '$2y$')) {
        $valid = password_verify($password, $db_pass);
    } else {
        // Αν είναι απλός (παλιός)
        $valid = ($password === $db_pass);
    }

    // Έλεγχος εγκυρότητας κωδικού
    if ($valid) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['username' => $username];
        header('Location: dashboard.php');
        exit;
    } else {
        $_SESSION['login_error'] = "Λάθος όνομα χρήστη ή κωδικός.";
        header('Location: index.php');
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}