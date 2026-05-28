<?php
require 'config.php';
$login = 'aksanti';
$password = '1234';

echo "Test with nom='aksanti' and code_pin='1234'<br>";
$stmt = $pdo->prepare("SELECT * FROM eleves WHERE TRIM(tuteur_tel) = :login OR LOWER(TRIM(nom)) = LOWER(:login)");
$stmt->execute([':login' => trim($login)]);
$eleve = $stmt->fetch();

if ($eleve) {
    echo "Eleve trouvé. ID: " . $eleve['id'] . "<br>";
    echo "Hash DB: " . $eleve['code_pin'] . "<br>";
    if (password_verify($password, $eleve['code_pin'])) {
        echo "Password OK<br>";
    } else {
        echo "Password INVALID<br>";
        echo "Generated Hash for 1234: " . password_hash($password, PASSWORD_DEFAULT) . "<br>";
    }
} else {
    echo "Eleve NON trouvé.<br>";
}
?>
