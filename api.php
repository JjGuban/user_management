<?php
header('Content-Type: application/json');

$dsn = 'mysql:host=localhost;dbname=user_management_db;charset=utf8mb4';
$username = 'root';
$password = '';
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

switch ($action) {
    case 'get_users':
        session_start();
        if (!isset($_SESSION['user']) || $_SESSION['user']['is_admin'] == 0) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        $search = '%' . ($input['search'] ?? '') . '%';
        $stmt = $pdo->prepare('SELECT user_id, username, firstname, lastname, is_admin, date_added 
                               FROM users 
                               WHERE username LIKE ? OR firstname LIKE ? OR lastname LIKE ? 
                               ORDER BY date_added DESC');
        $stmt->execute([$search, $search, $search]);
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
        break;

    case 'add_user':
        session_start();
        if (!isset($_SESSION['user']) || $_SESSION['user']['is_admin'] == 0) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        $u = $input['user'];
        $hashed = password_hash($u['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (username, firstname, lastname, is_admin, password) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$u['username'], $u['firstname'], $u['lastname'], $u['is_admin'], $hashed]);
        echo json_encode(['success' => true]);
        break;

    case 'check_username':
        $username = trim($input['username'] ?? '');
        if (empty($username)) {
            echo json_encode(['success' => false, 'message' => 'Username required']);
            exit;
        }
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $exists = $stmt->fetchColumn() > 0;
        echo json_encode(['success' => true, 'exists' => $exists]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

?>