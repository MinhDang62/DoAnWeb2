<?php
require_once "myFunction.php";

try {
    $conn = connectDB();
    
    // Get all users with plain text passwords
    $stmt = runQuery("SELECT MAKH, MATKHAU FROM KHACHHANG", $conn);
    $users = $stmt->fetchAll();
    
    echo "Found " . count($users) . " users to process.\n\n";
    
    $updated = 0;
    foreach ($users as $user) {
        $makh = $user['MAKH'];
        $plainPassword = $user['MATKHAU'];
        
        // Check if the password is already hashed (bcrypt hashes start with $2)
        if (substr($plainPassword, 0, 1) !== '$') {
            // Hash the password
            $hashedPassword = password_hash($plainPassword, PASSWORD_BCRYPT);
            
            // Update the database
            $updateStmt = $conn->prepare("UPDATE KHACHHANG SET MATKHAU = :hash WHERE MAKH = :makh");
            $updateStmt->execute([':hash' => $hashedPassword, ':makh' => $makh]);
            
            echo "✓ Updated $makh: $plainPassword → " . substr($hashedPassword, 0, 20) . "...\n";
            $updated++;
        } else {
            echo "- $makh: Already hashed (skipped)\n";
        }
    }
    
    echo "\n✓ Successfully updated $updated passwords!\n";
    echo "\nYou can now login with:\n";
    echo "  Username: admin, Password: admin123\n";
    echo "  Username: nguyen.van.a, Password: abc123\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
