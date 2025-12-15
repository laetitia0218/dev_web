<?php
require_once __DIR__ . '/config/database.php';

$db = Database::getConnection();


$sql = "SELECT id, email FROM inscription";
$stmt = $db->query($sql);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h2>Utilisateurs existants:</h2>";
if (count($users) > 0) {
    echo "<ul>";
    foreach ($users as $user) {
        echo "<li>ID: " . $user['id'] . " | Email: " . $user['email'] . "</li>";
    }
    echo "</ul>";
} else {
    echo "<p>Aucun utilisateur trouvé. Créons un compte de test.</p>";
    
    
    $test_email = "test@example.com";
    $test_password = "test123";
    $hash = password_hash($test_password, PASSWORD_BCRYPT);
    
    $sql = "INSERT INTO inscription (email, mot_de_passe) VALUES (?, ?)";
    $stmt = $db->prepare($sql);
    $stmt->execute([$test_email, $hash]);
    
    echo "<p style='color: green;'>✓ Compte créé: <strong>$test_email</strong> / <strong>$test_password</strong></p>";
}
?>
