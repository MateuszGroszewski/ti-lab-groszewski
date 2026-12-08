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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_start();
    if (empty($_SESSION['uzytkownik'])) {
        odpowiedz(401, ['blad' => 'Zaloguj się, aby dodawać usługi.']);
    }
    if (!str_starts_with($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
        odpowiedz(415, ['blad' => 'Wysyłaj dane jako application/json.']);
    }
    $dane = json_decode(file_get_contents('php://input'), true);   // JSON nie trafia do $_POST
    if (!is_array($dane)) {
        odpowiedz(400, ['blad' => 'Niepoprawny JSON.']);
    }

    // walidacja: serwer sprawdza zawsze, JS można ominąć
    $nazwa = trim((string) ($dane['nazwa'] ?? ''));
    $cena = filter_var($dane['cena'] ?? null, FILTER_VALIDATE_INT);
    if ($nazwa === '' || mb_strlen($nazwa) > 100 || $cena === false || $cena <= 0) {
        odpowiedz(400, ['blad' => 'Podaj nazwę (do 100 znaków) i cenę większą od zera.']);
    }

    $z = $pdo->prepare('INSERT INTO uslugi (nazwa, cena) VALUES (:nazwa, :cena)');
    $z->execute(['nazwa' => $nazwa, 'cena' => $cena]);
    $z = $pdo->prepare('SELECT id, nazwa, cena, popularnosc FROM uslugi WHERE id = :id');
    $z->execute(['id' => (int) $pdo->lastInsertId()]);
    odpowiedz(201, $z->fetch());
}

header('Allow: GET, POST');
odpowiedz(405, ['blad' => 'Metoda niedozwolona.']);
