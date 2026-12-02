<?php
session_start();
require 'connection.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: employee-portal.html");
    exit();
}

$first_name  = trim($_POST['first_name'] ?? '');
$last_name   = trim($_POST['last_name'] ?? '');
$employee_id = trim($_POST['employee_id'] ?? '');
$password    = $_POST['password'] ?? '';
$role        = strtolower(trim($_POST['account_type'] ?? ''));

if (empty($first_name) || empty($last_name) || empty($employee_id) || empty($password) || empty($role)) {
    header("Location: employee-portal.html?error=missing_fields");
    exit();
}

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
        // Store session variables
        $_SESSION['employee_logged_in'] = true;
        $_SESSION['employee_id']        = $user['employee_id'];
        $_SESSION['employee_name']      = $user['first_name'] . ' ' . $user['last_name'];
        $_SESSION['employee_role']      = $user['role']; // 'manager' or 'barista'

        // Redirect to your dashboard (or back to portal with role parameter)
        header("Location: dashboard.php");
        exit();
    } else {
        header("Location: employee-portal.html?error=invalid_credentials");
        exit();
    }
} catch (PDOException $e) {
    header("Location: employee-portal.html?error=db_error");
    exit();
}
?>