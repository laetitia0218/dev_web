<?php
session_start();

echo "TEST SESSION<br>";
echo "Session ID: " . session_id() . "<br>";


$_SESSION['test'] = 'valeur de test';
echo "Test 1 - Défini: " . $_SESSION['test'] . "<br>";


echo "POST data: " . print_r($_POST, true) . "<br>";


echo "GET data: " . print_r($_GET, true) . "<br>";

if (isset($_GET['redirect'])) {
    echo "Tentative de redirection vers: " . $_GET['redirect'] . "<br>";
    header("Location: " . $_GET['redirect']);
    exit;
}


echo "<a href='test_session.php?redirect=test_session.php?action=check'>Teste redirection</a>";
echo "<br><br>";


echo "<form method='POST'>";
echo "<input type='hidden' name='return_to' value='test_session.php?action=check'>";
echo "<input type='email' name='email' placeholder='Email' value='test@test.com'>";
echo "<input type='password' name='password' placeholder='Password' value='123'>";
echo "<button type='submit'>Tester POST</button>";
echo "</form>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "POST reçu! Return to: " . ($_POST['return_to'] ?? 'VIDE') . "<br>";
    $_SESSION['test_post'] = $_POST['return_to'];
}

echo "<br><a href='test_session.php?action=check'>Vérifier session</a>";

if (isset($_GET['action']) && $_GET['action'] === 'check') {
    echo "<br>Session après retour: " . print_r($_SESSION, true);
}
?>
