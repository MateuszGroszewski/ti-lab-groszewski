<?php
// Uruchom raz w terminalu: php setup.php
require 'baza.php';

$pdo->exec('CREATE TABLE IF NOT EXISTS uslugi (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nazwa TEXT NOT NULL,
    cena INTEGER NOT NULL,
    popularnosc INTEGER NOT NULL DEFAULT 0
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS uzytkownicy (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    login TEXT NOT NULL UNIQUE,
    haslo_hash TEXT NOT NULL
)');

// 4 usługi, gdy tabela jest pusta:
if ((int) $pdo->query('SELECT COUNT(*) FROM uslugi')->fetchColumn() === 0) {
    $z = $pdo->prepare('INSERT INTO uslugi (nazwa, cena, popularnosc) VALUES (:nazwa, :cena, :popularnosc)');
    $uslugi = [
        ['nazwa' => 'Przegląd', 'cena' => 120, 'popularnosc' => 45],
        ['nazwa' => 'Wymiana dętki', 'cena' => 40, 'popularnosc' => 30],
        ['nazwa' => 'Centrowanie koła', 'cena' => 60, 'popularnosc' => 15],
        ['nazwa' => 'Serwis pełny', 'cena' => 350, 'popularnosc' => 10],
    ];
    foreach ($uslugi as $usluga) {
        $z->execute($usluga);
    }
}

// konto admina, gdy tabela jest pusta:
if ((int) $pdo->query('SELECT COUNT(*) FROM uzytkownicy')->fetchColumn() === 0) {
    $z = $pdo->prepare('INSERT INTO uzytkownicy (login, haslo_hash) VALUES (:login, :hash)');
    $z->execute(['login' => 'admin',
        'hash' => password_hash('Szprycha!2026', PASSWORD_DEFAULT)]);
}

echo "Baza gotowa.\n";
