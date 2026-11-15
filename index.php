<?php
$firma = "Szprycha";
$rok = date("Y");

$cennik = [
  ['nazwa' => 'Przegląd', 'cena' => 120],
  ['nazwa' => 'Serwis pełny', 'cena' => 250],
  ['nazwa' => 'Wymiana dętki', 'cena' => 30],
  ['nazwa' => 'Centrowanie koła', 'cena' => 50],
];

$imie = $_GET['imie'] ?? 'Gościu';

// dane do wykresu: najwyższa cena wyznacza pełną długość słupka
$maxCena = max(array_column($cennik, 'cena'));
$wysWiersza = 36;
$wysWykresu = count($cennik) * $wysWiersza;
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

      <table class="price-table">
        <thead>
          <tr><th>Usługa</th><th class="num">Cena</th></tr>
        </thead>
        <tbody>
<?php foreach ($cennik as $usluga): ?>
          <tr>
            <td><?= htmlspecialchars($usluga['nazwa']) ?></td>
            <td class="num"><?= $usluga['cena'] ?> zł</td>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table>

      <svg class="wykres" viewBox="0 0 420 <?= $wysWykresu ?>"
           role="img" aria-labelledby="wykres-tytul">
        <title id="wykres-tytul">Wykres cen usług</title>
<?php foreach ($cennik as $i => $usluga):
        $y = $i * $wysWiersza;
        $dlugosc = round($usluga['cena'] / $maxCena * 200); ?>
        <text x="0" y="<?= $y + 23 ?>"><?= htmlspecialchars($usluga['nazwa']) ?></text>
        <rect x="140" y="<?= $y + 6 ?>" width="<?= $dlugosc ?>" height="24" rx="4"/>
        <text x="<?= 148 + $dlugosc ?>" y="<?= $y + 23 ?>"><?= $usluga['cena'] ?> zł</text>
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
