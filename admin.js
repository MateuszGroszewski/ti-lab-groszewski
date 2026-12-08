// Lab 4: dodawanie usługi przez API, bez przeładowania strony.
// Bez JavaScriptu formularz dalej działa po staremu (POST do admin.php).
const formularz = document.querySelector('#form-dodaj');
const lista = document.querySelector('#lista-uslug');
const komunikat = document.querySelector('#komunikat');

function pokazKomunikat(tekst, rodzaj) {
  const div = document.createElement('div');
  div.className = 'alert alert-' + rodzaj;
  div.textContent = tekst;                 // textContent, nie innerHTML
  komunikat.replaceChildren(div);
}

function dopiszWiersz(usluga) {
  const tr = document.createElement('tr');

  const tdNazwa = document.createElement('td');
  tdNazwa.textContent = usluga.nazwa;      // <b> w nazwie zostaje tekstem

  const tdCena = document.createElement('td');
  tdCena.className = 'text-end';
  tdCena.textContent = usluga.cena + ' zł';

  // przycisk Usuń jak w wierszach z PHP (zwykły formularz do admin.php)
  const tdUsun = document.createElement('td');
  tdUsun.className = 'text-end';
  const form = document.createElement('form');
  form.method = 'post';
  form.className = 'd-inline';
  const akcja = document.createElement('input');
  akcja.type = 'hidden';
  akcja.name = 'akcja';
  akcja.value = 'usun';
  const id = document.createElement('input');
  id.type = 'hidden';
  id.name = 'id';
  id.value = usluga.id;
  const przycisk = document.createElement('button');
  przycisk.className = 'btn btn-sm btn-outline-danger';
  przycisk.textContent = 'Usuń';
  form.append(akcja, id, przycisk);
  tdUsun.append(form);

  tr.append(tdNazwa, tdCena, tdUsun);
  lista.append(tr);
}

formularz.addEventListener('submit', async function (event) {
  event.preventDefault();                  // zatrzymaj zwykłe wysłanie formularza
  const nazwa = formularz.nazwa.value.trim();
  const cena = Number(formularz.cena.value);

  try {
    const odpowiedz = await fetch('api.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ nazwa, cena }),
    });
    const dane = await odpowiedz.json();

    if (odpowiedz.status === 201) {
      dopiszWiersz(dane);
      formularz.reset();
      pokazKomunikat('Usługa dodana.', 'success');
    } else {
      pokazKomunikat(dane.blad || 'Błąd HTTP ' + odpowiedz.status, 'danger');
    }
  } catch (blad) {
    pokazKomunikat('Nie udało się połączyć z serwerem.', 'danger');
  }
});
