<?php
$firma = "Szprycha";
$rok = date("Y");

require 'baza.php';
$cennik = $pdo->query('SELECT nazwa, cena, popularnosc FROM uslugi ORDER BY cena')->fetchAll();

$imie = $_GET['imie'] ?? 'Gościu';

// dane do wykresu: największa popularność wyznacza pełną długość słupka
// (te same wymiary co rysujWykres() w app.js, który podmienia ten wykres)
$najwieksza = max([1, ...array_column($cennik, 'popularnosc')]);
$wysWiersza = 40;
$wysWykresu = max(1, count($cennik) * $wysWiersza);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Szprycha – pracownia rowerowa w Bydgoszczy</title>
  <link rel="stylesheet" href="style.css">
  <script src="app.js" defer></script>
</head>
<body>
  <header class="site-header">
    <a class="logo" href="#">
      <svg viewBox="0 0 120 64" width="72" height="38"
           role="img" aria-labelledby="logo-tytul">
        <title id="logo-tytul">Szprycha</title>
        <circle cx="28" cy="42" r="18" fill="none" stroke="#fff" stroke-width="4"/>
        <circle cx="92" cy="42" r="18" fill="none" stroke="#fff" stroke-width="4"/>
        <!-- rama: widelec, rura dolna, podsiodłowa, tylny trójkąt, górna i kierownica -->
        <polyline points="92,42 84,20 58,42 50,18 28,42 58,42 50,18 84,20 80,12"
                  fill="none" stroke="#f28c3a" stroke-width="4"
                  stroke-linejoin="round" stroke-linecap="round"/>
      </svg>
      <span>Szprycha</span>
    </a>
    <button class="menu-toggle" aria-expanded="false" aria-controls="menu">☰ Menu</button>
    <nav class="menu" id="menu">
      <a href="#uslugi">Usługi</a>
      <a href="#cennik">Cennik</a>
      <a href="#kontakt">Kontakt</a>
    </nav>
  </header>

  <main>
    <p class="powitanie">Cześć, <?= htmlspecialchars($imie) ?>!</p>

    <section id="uslugi">
      <h2>Usługi</h2>
      <p>Serwis, przeglądy i naprawy rowerów. Opis usług wkrótce.</p>
    </section>

    <section id="cennik">
      <h2>Cennik</h2>
      <div class="cards">
        <article class="card">
          <h3>Przegląd</h3>
          <p>Hamulce i przerzutki.</p>
          <p class="card__price">od 120 zł</p>
        </article>
        <article class="card card--highlight">
          <p class="card__badge">Najczęściej wybierane</p>
          <h3>Serwis pełny</h3>
          <p>Rozebranie, czyszczenie i regulacja całego roweru.</p>
          <p class="card__price">od 250 zł</p>
        </article>
        <article class="card">
          <h3>Wymiana dętki</h3>
          <p>Szybka naprawa przebitego koła.</p>
          <p class="card__price">od 30 zł</p>
        </article>
      </div>

      <label class="filtr" for="max">Pokaż usługi do ceny (zł):
        <input id="max" type="number" min="0" inputmode="numeric" placeholder="np. 100">
      </label>

      <p id="status" role="status"></p>

      <table class="price-table">
        <thead>
          <tr><th>Usługa</th><th class="num">Cena</th></tr>
        </thead>
        <tbody id="cennik-tabela">
<?php foreach ($cennik as $usluga): ?>
          <tr>
            <td><?= htmlspecialchars($usluga['nazwa']) ?></td>
            <td class="num"><?= $usluga['cena'] ?> zł</td>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table>

      <svg class="wykres" id="wykres" viewBox="0 0 520 <?= $wysWykresu ?>"
           role="img" aria-labelledby="wykres-tytul">
        <title id="wykres-tytul">Wykres popularności usług</title>
<?php foreach ($cennik as $i => $usluga):
        $y = $i * $wysWiersza;
        $dlugosc = round($usluga['popularnosc'] / $najwieksza * 260); ?>
        <text x="0" y="<?= $y + 19 ?>"><?= htmlspecialchars($usluga['nazwa']) ?></text>
        <rect x="180" y="<?= $y ?>" width="<?= $dlugosc ?>" height="28" rx="4"/>
        <text x="<?= 188 + $dlugosc ?>" y="<?= $y + 19 ?>"><?= (int) $usluga['popularnosc'] ?></text>
<?php endforeach; ?>
      </svg>
    </section>
  </main>

  <footer id="kontakt">
    <h2>Kontakt</h2>
    <p>ul. Gdańska 10, 85-005 Bydgoszcz</p>
    <p>Tel.: <a href="tel:+48500100200">500 100 200</a></p>
    <p>E-mail: <a href="mailto:kontakt@szprycha.pl">kontakt@szprycha.pl</a></p>
    <p>&copy; <?= $rok ?> <?= $firma ?></p>
  </footer>
</body>
</html>
