<?php
// config/db.php
// Connexion a la base de donnees MySQL (XAMPP)

$host = "localhost";
$dbname = "viking_crud";
$user = "root";       // utilisateur par defaut de XAMPP
$password = "";        // mot de passe par defaut de XAMPP (vide)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion a la base de donnees : " . $e->getMessage());
}
