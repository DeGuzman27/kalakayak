<?php
require 'connection.php';

try {
    // 1. Create the employees table
    $conn->exec("CREATE TABLE IF NOT EXISTS employees (
        id INT AUTO_INCREMENT PRIMARY KEY,
        employee_id VARCHAR(50) NOT NULL UNIQUE,
        first_name VARCHAR(100) NOT NULL,
        last_name VARCHAR(100) NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('barista', 'manager') NOT NULL DEFAULT 'barista',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // 2. Define the Super Admin (Manager) and Admin (Employee/Barista) accounts
    $accounts = [
        [
            'employee_id' => '202611001',
            'first_name'  => 'Joshua Nathaniel',
            'last_name'   => 'Antazo',
            'password'    => password_hash('SuperAdmin@2026', PASSWORD_DEFAULT),
            'role'        => 'manager' // Super Admin
        ],
        [
            'employee_id' => '202620001',
            'first_name'  => 'Lloyd Henry',
            'last_name'   => 'De Guzman',
            'password'    => password_hash('AdminBarista@2026', PASSWORD_DEFAULT),
            'role'        => 'barista' // Admin / Employee
        ],
        [
            'employee_id' => '202620002',
            'first_name'  => 'John Michael',
            'last_name'   => 'Perez',
            'password'    => password_hash('AdminBarista@2026', PASSWORD_DEFAULT),
            'role'        => 'barista' // Admin / Employee
        ]
    ];

    // 3. Insert accounts (ignores if employee_id already exists)
    $stmt = $conn->prepare("INSERT IGNORE INTO employees (employee_id, first_name, last_name, password, role) 
                            VALUES (:employee_id, :first_name, :last_name, :password, :role)");

    foreach ($accounts as $acc) {
        $stmt->execute([
            ':employee_id' => $acc['employee_id'],
            ':first_name'  => $acc['first_name'],
            ':last_name'   => $acc['last_name'],
            ':password'    => $acc['password'],
            ':role'        => $acc['role']
        ]);
    }

    echo "<h3>Accounts created successfully!</h3>";
    echo "<ul>
            <li><strong>Super Admin (Manager):</strong> ID: <code>202611001</code> | Name: Joshua Nathaniel Antazo | Pass: <code>SuperAdmin@2026</code></li>
            <li><strong>Admin (Barista):</strong> ID: <code>202620001</code> | Name: Lloyd Henry De Guzman | Pass: <code>AdminBarista@2026</code></li>
            <li><strong>Admin (Barista):</strong> ID: <code>202620002</code> | Name: John Michael Perez | Pass: <code>AdminBarista@2026</code></li>
            </ul>";
    echo "<p><em>Delete this setup file after running it for security.</em></p>";

} catch (PDOException $e) {
    echo "Error: " . htmlspecialchars($e->getMessage());
}
?>