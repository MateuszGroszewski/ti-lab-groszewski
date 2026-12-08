const przycisk = document.querySelector('.menu-toggle');
const menu = document.querySelector('.menu');

przycisk.addEventListener('click', function () {
  const otwarte = menu.classList.toggle('menu--open');
  przycisk.setAttribute('aria-expanded', otwarte);
});

// Lab 4: cennik z API przez fetch
const statusInfo = document.querySelector('#status');
const tabela = document.querySelector('#cennik-tabela');

function pokazTabele(uslugi) {
  tabela.replaceChildren();               // usuń wiersze narysowane przez PHP
  uslugi.forEach(function (usluga) {
    const tr = document.createElement('tr');
    const tdNazwa = document.createElement('td');
    tdNazwa.textContent = usluga.nazwa;   // textContent, nie innerHTML (XSS)
    const tdCena = document.createElement('td');
    tdCena.className = 'num';
    tdCena.textContent = usluga.cena + ' zł';
    tr.append(tdNazwa, tdCena);
    tabela.append(tr);
  });
  statusInfo.textContent = uslugi.length === 0 ? 'Brak usług w cenniku.' : '';
}

async function wczytajUslugi() {
  try {
    const odpowiedz = await fetch('api.php');
    if (!odpowiedz.ok) throw new Error('HTTP ' + odpowiedz.status);
    pokazTabele(await odpowiedz.json());
  } catch (blad) {
    statusInfo.textContent = 'Nie udało się wczytać cennika.';
  }
}

if (statusInfo && tabela) {               // tylko na stronie z cennikiem (index.php)
  wczytajUslugi();
}
