<?php 
session_start(); 
if (!isset($_SESSION['user'])) { 
    header("Location: login.php"); 
    exit; 
} 
?>
<!doctype html>
<html lang="el">
<head>
    <meta charset="utf-8">

    <title>Export Μετρήσεων</title>

    <!-- XLSX -->
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

    <!-- Flatpickr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

  <style>
    body {
        background: #e5e7eb;
        font-family: Arial, sans-serif;
        padding: 40px;
    }

    .wrapper {
        max-width: 540px; 
        margin: auto;
    }

    .box {
        background: white;
        padding: 32px 40px; 
        border-radius: 18px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.20);
    }

    h2 {
        text-align: center;
        margin-bottom: 28px;
        font-size: 24px;
        font-weight: bold;
        color: #0c1529;
    }

    label {
        font-weight: bold;
        margin-bottom: 6px;
        display: block;
        font-size: 15px;
        color: #0c1529;
    }

    input, select {
        width: 100%;
        padding: 14px;
        border-radius: 10px;
        border: 1px solid #9bb4d4;
        font-size: 16px;
        margin-bottom: 22px;
        box-sizing: border-box;
    }

    .btn {
        width: 100%;
        padding: 14px;
        background: #0c1529;
        border: none;
        color: white;
        font-size: 18px;
        border-radius: 12px;
        cursor: pointer;
        margin-top: 10px;
    }

    .btn:hover { background: #002244; }

    .back-btn {
        width: 100%;
        padding: 12px;
        margin-top: 15px;
        background: #859bb5;
        border: none;
        color: white;
        font-size: 17px;
        border-radius: 10px;
        cursor: pointer;
    }

    .back-btn:hover { background: #6d879e; }
</style>


</head>

<body>

    <div class="wrapper">
        <div class="box">
            <h2>Εξαγωγή μετρήσεων</h2>

            <label>Από ημερομηνία:</label>
            <input type="text" id="from">

            <label>Έως ημερομηνία:</label>
            <input type="text" id="to">

            <label>Τύπος αρχείου:</label>
            <select id="format">
                <option value="csv">CSV</option>
                <option value="json">JSON</option>
                <option value="xlsx">Excel</option>
            </select>

            <button class="btn" onclick="exportData()">Export →</button>
            <button class="back-btn" onclick="window.location.href='dashboard.php'">← Πίσω</button>
        </div>
    </div>

    <script src="exportv.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        flatpickr("#from", { dateFormat: "Y-m-d" });
        flatpickr("#to",   { dateFormat: "Y-m-d" });
    });
    </script>

</body>
</html>
