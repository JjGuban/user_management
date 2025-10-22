<?php
require 'api.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];

    switch ($action) {
        case 'register':
            $username = trim($_POST['username']);
            $firstname = trim($_POST['firstname']);
            $lastname = trim($_POST['lastname']);
            $password = $_POST['password'];

            if (strlen($password) < 8) {
                header('Location: register.php?error=weak_password');
                exit;
            }

            $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                header('Location: register.php?error=username_taken');
                exit;
            }

            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, firstname, lastname, password) VALUES (?, ?, ?, ?)');
            $stmt->execute([$username, $firstname, $lastname, $hashed]);

            header('Location: login.php?registered=true');
            break;


        case 'login':
            $username = $_POST['username'];
            $password = $_POST['password'];

            $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user'] = $user;
                header('Location: index.php');
            } else {
                header('Location: login.php?error=1');
            }
            break;

        case 'logout':
            session_destroy();
            header('Location: login.php');
            break;
    }
}