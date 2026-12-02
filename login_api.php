<?php
session_start();
header('Content-Type: application/json');
require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$data        = json_decode(file_get_contents('php://input'), true);
$first_name  = trim($data['firstName'] ?? '');
$last_name   = trim($data['lastName'] ?? '');
$employee_id = trim($data['employeeId'] ?? '');
$password    = $data['password'] ?? '';
$role        = strtolower(trim($data['role'] ?? ''));

try {
    $stmt = $conn->prepare("SELECT * FROM employees 
                            WHERE employee_id = :emp_id 
                              AND LOWER(first_name) = LOWER(:fname) 
                              AND LOWER(last_name) = LOWER(:lname) 
                              AND role = :role 
                            LIMIT 1");
    $stmt->execute([
        ':emp_id' => $employee_id,
        ':fname'  => $first_name,
        ':lname'  => $last_name,
        ':role'   => $role
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['employee_id']   = $user['employee_id'];
        $_SESSION['employee_name'] = $user['first_name'] . ' ' . $user['last_name'];
        $_SESSION['employee_role'] = $user['role'];

        echo json_encode([
            'success' => true,
            'name'    => $_SESSION['employee_name'],
            'id'      => $user['employee_id'],
            'role'    => $user['role']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid name, ID, password, or account role.']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error.']);
}
?>
