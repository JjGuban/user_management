<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION['user']['is_admin'] == 1) {
    header('Location: all_users.php');
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Welcome</title>
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <style>
        body {
            background-color: #f8f9fc;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 500px;
        }

        h2 {
            font-weight: 600;
            color: #0d6efd;
            margin-bottom: 20px;
        }

        .btn-danger {
            border-radius: 8px;
            padding: 10px 20px;
        }

        .btn-danger:hover {
            transform: scale(1.05);
            transition: 0.2s ease-in-out;
            opacity: 0.9;
        }
    </style>
</head>

<body class="p-4">
    <div class="container">
        <h2>Henlo! <?= htmlspecialchars($user['username']) ?> :D</h2>
        <a href="logout.php" class="btn btn-danger mt-3">Logout</a>
    </div>
</body>

</html>
