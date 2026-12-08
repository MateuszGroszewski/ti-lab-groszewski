<?php
require 'baza.php';

header('Content-Type: application/json; charset=utf-8');   // to jest JSON, nie HTML

function odpowiedz(int $kod, array $dane): void {
    http_response_code($kod);
    echo json_encode($dane, JSON_UNESCAPED_UNICODE);   // "dętki", nie "dętki"
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $max = trim($_GET['max'] ?? '');
    if ($max === '') {
        $uslugi = $pdo->query('SELECT id, nazwa, cena, popularnosc FROM uslugi ORDER BY cena')->fetchAll();
    } else {
        if (!ctype_digit($max)) {
            odpowiedz(400, ['blad' => 'Parametr max musi być liczbą całkowitą.']);
        }
        $z = $pdo->prepare('SELECT id, nazwa, cena, popularnosc FROM uslugi WHERE cena <= :max ORDER BY cena');
        $z->execute(['max' => (int) $max]);            // prepare(), nigdy sklejanie SQL
        $uslugi = $z->fetchAll();
    }
    odpowiedz(200, $uslugi);
}

header('Allow: GET');
odpowiedz(405, ['blad' => 'Metoda niedozwolona.']);
