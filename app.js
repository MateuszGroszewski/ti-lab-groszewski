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
  statusInfo.textContent = uslugi.length === 0 ? 'Brak usług w tej cenie.' : '';
}

const wykres = document.querySelector('#wykres');
const poleMax = document.querySelector('#max');
const SVG_NS = 'http://www.w3.org/2000/svg';

function rysujWykres(uslugi) {
  const tytul = wykres.querySelector('title');   // zostawiamy tytuł (dostępność)
  wykres.replaceChildren(tytul);
  const najwieksza = Math.max(1, ...uslugi.map(u => u.popularnosc));

  uslugi.forEach(function (usluga, i) {
    const y = i * 40;
    const dlugosc = usluga.popularnosc / najwieksza * 260;

    const nazwa = document.createElementNS(SVG_NS, 'text');
    nazwa.setAttribute('x', 0);
    nazwa.setAttribute('y', y + 19);
    nazwa.textContent = usluga.nazwa;

    const pasek = document.createElementNS(SVG_NS, 'rect');
    pasek.setAttribute('x', 180);
    pasek.setAttribute('y', y);
    pasek.setAttribute('width', dlugosc);
    pasek.setAttribute('height', 28);
    pasek.setAttribute('rx', 4);

    const wartosc = document.createElementNS(SVG_NS, 'text');
    wartosc.setAttribute('x', 188 + dlugosc);
    wartosc.setAttribute('y', y + 19);
    wartosc.textContent = usluga.popularnosc;

    wykres.append(nazwa, pasek, wartosc);
  });
  wykres.setAttribute('viewBox', '0 0 520 ' + Math.max(1, uslugi.length * 40));
}

async function wczytajUslugi(max = '') {
  const adres = max === ''
    ? 'api.php'
    : 'api.php?max=' + encodeURIComponent(max);
  try {
    const odpowiedz = await fetch(adres);
    if (!odpowiedz.ok) throw new Error('HTTP ' + odpowiedz.status);
    const uslugi = await odpowiedz.json();
    pokazTabele(uslugi);
    rysujWykres(uslugi);
  } catch (blad) {
    statusInfo.textContent = 'Nie udało się wczytać cennika.';
  }
}

if (statusInfo && tabela && wykres) {     // tylko na stronie z cennikiem (index.php)
  wczytajUslugi();

  // filtr na żywo z debounce: zapytanie dopiero po 300 ms ciszy
  let opoznienie;
  poleMax.addEventListener('input', function () {
    clearTimeout(opoznienie);             // kasujemy poprzednie odliczanie
    opoznienie = setTimeout(function () {
      wczytajUslugi(poleMax.value.trim()); // api.php?max=350
    }, 300);
  });
}
