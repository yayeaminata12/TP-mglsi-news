<?php
// Paramètres de connexion à la base de données
// Adapte ces valeurs à ton environnement local (XAMPP/WAMP/MySQL)
$db_host = 'localhost';
$db_name = 'mglsi_news';
$db_user = 'root';       // remplace par 'mglsi_user' si tu utilises le compte créé dans le .sql
$db_pass = '';           // remplace par 'passer' si tu utilises mglsi_user

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données : ' . $e->getMessage());
}
