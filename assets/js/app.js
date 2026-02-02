// public/assets/js/app.js

// Booking availability auto-check
(function () {
  const vehicleId = document.getElementById('vehicle_id');
  const s = document.getElementById('start_date');
  const e = document.getElementById('end_date');
  const box = document.getElementById('availBox');

  if (!vehicleId || !s || !e || !box) return;

  async function check() {
    if (!s.value || !e.value) return;

    box.style.display = 'block';
    box.textContent = 'Checking availability...';

    const url = `index.php?url=booking/ajaxAvailability&vehicle_id=${encodeURIComponent(vehicleId.value)}&start_date=${encodeURIComponent(s.value)}&end_date=${encodeURIComponent(e.value)}`;
    const res = await fetch(url, { headers: { 'Accept': 'application/json' }});
    const data = await res.json();

    box.textContent = data.message;
    box.className = 'alert ' + (data.ok ? 'alert-info' : 'alert-danger');
  }

  s.addEventListener('change', check);
  e.addEventListener('change', check);
})();

// Optional autocomplete for vehicle search
(function () {
  const input = document.getElementById('searchBox');
  const holder = document.getElementById('suggestions');
  if (!input || !holder) return;

  let timer = null;

  function clearBox() {
    holder.innerHTML = '';
  }

  async function run(term) {
    if (!term || term.length < 2) { clearBox(); return; }

    const url = `index.php?url=vehicle/ajaxAutocomplete&term=${encodeURIComponent(term)}`;
    const res = await fetch(url, { headers: { 'Accept': 'application/json' }});
    const items = await res.json();

    if (!Array.isArray(items) || items.length === 0) { clearBox(); return; }

    const box = document.createElement('div');
    box.className = 'suggestions-box';

    items.forEach(it => {
      const row = document.createElement('div');
      row.className = 'suggestions-item';
      row.textContent = `${it.brand} ${it.model} - ${it.plate_no}`;
      row.onclick = () => {
        input.value = it.plate_no;
        clearBox();
      };
      box.appendChild(row);
    });

    holder.innerHTML = '';
    holder.appendChild(box);
  }

  input.addEventListener('input', () => {
    clearTimeout(timer);
    timer = setTimeout(() => run(input.value.trim()), 250);
  });

  document.addEventListener('click', (ev) => {
    if (!holder.contains(ev.target) && ev.target !== input) clearBox();
  });
})();
