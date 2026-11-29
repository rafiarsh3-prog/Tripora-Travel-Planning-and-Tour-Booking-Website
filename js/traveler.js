/* ============ TRAVELER PORTAL ============ */
const me = initPortal('Traveler');
let D = db();

/* ---------- renderers ---------- */
function renderStats() {
  document.getElementById('stBook').innerText = D.bookings.filter(b => b.travelerId === me.id).length;
  document.getElementById('stItin').innerText = D.itineraries.filter(i => i.userId === me.id).length;
  document.getElementById('stRev').innerText = D.reviews.filter(r => r.userId === me.id).length;
  document.getElementById('stPack').innerText = D.packages.length;
  document.getElementById('homeAnn').innerText = D.announcements.length ? D.announcements[D.announcements.length - 1].text : 'No announcements.';
}
function renderBrowse(q) {
  q = (q || '').toLowerCase();
  const dl = document.getElementById('destList'), pl = document.getElementById('packList');
  dl.innerHTML = ''; pl.innerHTML = '';
  D.destinations.filter(d => (d.name + d.location).toLowerCase().includes(q)).forEach(d => {
    const c = document.createElement('div'); c.className = 'card';
    c.innerHTML = `<img src="${d.img}" alt="${d.name}"><div class="card-body"><h3>${d.name}</h3><p>${d.location} · ${d.desc}</p></div>`;
    dl.appendChild(c);
  });
  D.packages.filter(p => p.title.toLowerCase().includes(q)).forEach(p => {
    const dest = byId(D.destinations, p.destId), c = document.createElement('div'); c.className = 'card';
    c.innerHTML = `<div class="card-body"><h3>${p.title}</h3><p>${dest ? dest.name : ''} · ${p.days} days</p><p>${p.inclusions}</p><div class="price">${money(p.price)}</div></div>`;
    pl.appendChild(c);
  });
}
function renderStay() {
  const hb = document.getElementById('hotelBody'), tb = document.getElementById('transBody');
  hb.innerHTML = ''; tb.innerHTML = '';
  D.hotels.forEach(h => h.rooms.forEach(r => {
    const tr = document.createElement('tr');
    tr.innerHTML = `<td>${h.name}<br><span class="small">${h.address}</span></td><td>${r.type}</td><td>${r.capacity}</td><td>${money(r.price)}</td><td>${badge(r.available ? 'Available' : 'Unavailable')}</td>`;
    hb.appendChild(tr);
  }));
  D.transports.forEach(t => t.routes.forEach(r => {
    const v = byId(t.vehicles, r.vehicleId) || {type:'-', capacity:'-', available:false}, tr = document.createElement('tr');
    tr.innerHTML = `<td>${r.from} → ${r.to}</td><td>${v.type}</td><td>${v.capacity}</td><td>${money(r.fare)}</td><td>${badge(v.available ? 'Available' : 'Unavailable')}</td>`;
    tb.appendChild(tr);
  }));
}
function fillSelects() {
  const pk = D.packages.map(p => `<option value="${p.id}">${p.title} (${money(p.price)})</option>`).join('');
  document.getElementById('bgPack').innerHTML = pk; document.getElementById('bkPack').innerHTML = pk;
  document.getElementById('bgRoom').innerHTML = '<option value="0">None</option>' +
    D.hotels.flatMap(h => h.rooms.map(r => `<option value="${r.price}">${h.name} – ${r.type} (${money(r.price)})</option>`)).join('');
  document.getElementById('bgRoute').innerHTML = '<option value="0">None</option>' +
    D.transports.flatMap(t => t.routes.map(r => `<option value="${r.fare}">${r.from} → ${r.to} (${money(r.fare)})</option>`)).join('');
  fillReviewSelect();
}
function fillReviewSelect() {
  const done = D.bookings.filter(b => b.travelerId === me.id && b.tourStatus === 'Completed' && !D.reviews.some(r => r.bookingId === b.id));
  document.getElementById('rvBooking').innerHTML = done.length
    ? done.map(b => `<option value="${b.id}">${b.id} – ${(byId(D.packages, b.packageId) || {}).title}</option>`).join('')
    : '<option value="">No completed tours to review</option>';
}

/* ---------- itinerary list (create / update / delete DOM) ---------- */
function itinRow(it) {
  const li = document.createElement('li');                       // DOM CREATE
  const span = document.createElement('span');
  span.innerText = `${it.date} — ${it.title}` + (it.note ? ` (${it.note})` : '');
  li.appendChild(span);
  const box = document.createElement('span');
  box.appendChild(btn('Edit', 'light', () => {
    const t = prompt('Edit activity title:', it.title);
    if (!t || !t.trim()) return;
    it.title = t.trim();
    span.innerText = `${it.date} — ${it.title}` + (it.note ? ` (${it.note})` : '');   // DOM UPDATE (innerText)
    save(D); toast('Itinerary item updated');
  }));
  box.appendChild(btn('Remove', '', () => {
    li.parentNode.removeChild(li);                               // DOM DELETE (removeChild)
    D.itineraries = D.itineraries.filter(x => x.id !== it.id);
    save(D); renderStats(); toast('Item removed');
  }));
  li.appendChild(box);
  return li;
}
function renderItin() {
  const ul = document.getElementById('itinList'); ul.innerHTML = '';
  D.itineraries.filter(i => i.userId === me.id).sort((a, b) => a.date.localeCompare(b.date)).forEach(i => ul.appendChild(itinRow(i)));
}
document.getElementById('itinForm').addEventListener('submit', e => {
  e.preventDefault();
  if (!need('itTitle', 'itDate')) return;
  const it = {id: uid('i'), userId: me.id, title: val('itTitle'), date: val('itDate'), note: val('itNote')};
  D.itineraries.push(it); save(D);
  document.getElementById('itinList').appendChild(itinRow(it));  // DOM CREATE → appendChild
  e.target.reset(); renderStats(); toast('Added to itinerary');
});

/* ---------- budget (DOM update via innerHTML) ---------- */
document.getElementById('budgetForm').addEventListener('submit', e => {
  e.preventDefault();
  const p = byId(D.packages, val('bgPack')), n = +val('bgPeople'), nights = +val('bgNights');
  if (!p || n < 1 || nights < 0) { toast('Check travelers and nights', true); return; }
  const pack = p.price * n, hotel = +val('bgRoom') * nights, trans = +val('bgRoute') * n, other = +val('bgOther') || 0;
  document.getElementById('budgetResult').innerHTML =               // DOM UPDATE (innerHTML)
    `<table><tr><td>Package (${n} × ${money(p.price)})</td><td>${money(pack)}</td></tr>
     <tr><td>Accommodation (${nights} nights)</td><td>${money(hotel)}</td></tr>
     <tr><td>Transport (${n} × fare)</td><td>${money(trans)}</td></tr>
     <tr><td>Other costs</td><td>${money(other)}</td></tr>
     <tr><th>Total estimate</th><th>${money(pack + hotel + trans + other)}</th></tr></table>`;
});

/* ---------- booking request + my bookings ---------- */
function bookingRow(b) {
  const p = byId(D.packages, b.packageId) || {title: '-'}, tr = document.createElement('tr');   // DOM CREATE
  tr.innerHTML = `<td>${b.id}</td><td>${p.title}</td><td>${b.date}</td><td>${b.people}</td><td class="st">${badge(b.status)}</td><td>${b.tourStatus || '-'}</td>`;
  const act = document.createElement('td');
  if (b.status === 'Pending') act.appendChild(btn('Cancel request', 'light', () => {
    b.status = 'Cancelled'; save(D);
    tr.querySelector('.st').innerHTML = badge('Cancelled');       // DOM UPDATE (innerHTML)
    act.innerText = '-'; toast('Request cancelled');
  })); else act.innerText = '-';
  tr.appendChild(act);
  return tr;
}
function renderBookings() {
  const tb = document.getElementById('myBody'); tb.innerHTML = '';
  D.bookings.filter(b => b.travelerId === me.id).forEach(b => tb.appendChild(bookingRow(b)));
}
document.getElementById('bookForm').addEventListener('submit', e => {
  e.preventDefault();
  if (!need('bkPack', 'bkDate', 'bkPeople')) return;
  if (+val('bkPeople') < 1) { toast('At least 1 traveler', true); return; }
  if (new Date(val('bkDate')) < new Date(new Date().toDateString())) { toast('Choose a future date', true); return; }
  const nextNo = String(D.bookings.length + 1).padStart(3, '0');
  const b = {id: 'TRP-' + nextNo + Math.floor(Math.random() * 9), travelerId: me.id, travelerName: D.users.find(u => u.id === me.id).name,
    packageId: val('bkPack'), date: val('bkDate'), people: +val('bkPeople'), note: val('bkNote'), status: 'Pending', guideId: '', tourStatus: '', notes: []};
  D.bookings.push(b); save(D);
  document.getElementById('myBody').appendChild(bookingRow(b));   // DOM CREATE → appendChild
  e.target.reset(); renderStats(); toast('Booking request submitted (Pending)');
});

/* ---------- reviews ---------- */
function reviewRow(r) {
  const li = document.createElement('li');
  li.innerHTML = `<span>${'★'.repeat(r.rating)} — ${r.text} <span class="small">(${r.bookingId})</span></span>`;
  li.appendChild(btn('Delete', '', () => {
    li.parentNode.removeChild(li);                                // DOM DELETE
    D.reviews = D.reviews.filter(x => x.id !== r.id); save(D); renderStats(); fillReviewSelect();
  }));
  return li;
}
document.getElementById('revForm').addEventListener('submit', e => {
  e.preventDefault();
  if (!need('rvBooking', 'rvText')) return;
  const r = {id: uid('rv'), userId: me.id, userName: me.name, bookingId: val('rvBooking'), rating: +val('rvRating'), text: val('rvText')};
  D.reviews.push(r); save(D);
  document.getElementById('revList').appendChild(reviewRow(r));   // DOM CREATE
  e.target.reset(); renderStats(); fillReviewSelect(); toast('Review submitted');
});

/* ---------- profile (DOM update via innerText) ---------- */
function showProfile() {
  const u = D.users.find(x => x.id === me.id);
  document.getElementById('pfName').value = u.name; document.getElementById('pfPhone').value = u.phone;
  document.getElementById('profCard').innerText = `${u.name} · ${u.email} · ${u.phone}`;
}
document.getElementById('profForm').addEventListener('submit', e => {
  e.preventDefault();
  if (!need('pfName', 'pfPhone')) return;
  const u = D.users.find(x => x.id === me.id), np = document.getElementById('pfPass').value;
  if (np && np.length < 4) { toast('Password must be 4+ characters', true); return; }
  u.name = val('pfName'); u.phone = val('pfPhone'); if (np) u.password = np;
  save(D); setSession(u);
  document.getElementById('userName').innerText = u.name;         // DOM UPDATE (innerText)
  document.getElementById('profCard').innerText = `${u.name} · ${u.email} · ${u.phone}`;
  document.getElementById('pfPass').value = ''; toast('Profile saved');
});

/* ---------- init ---------- */
document.getElementById('searchBox').addEventListener('input', e => renderBrowse(e.target.value));
if (me) {
  renderStats(); renderBrowse(); renderStay(); fillSelects(); renderItin(); renderBookings(); showProfile();
  const rl = document.getElementById('revList');
  D.reviews.filter(r => r.userId === me.id).forEach(r => rl.appendChild(reviewRow(r)));
}
