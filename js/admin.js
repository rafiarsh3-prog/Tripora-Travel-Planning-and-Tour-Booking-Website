/* ============ ADMINISTRATOR PORTAL ============ */
const me = initPortal('Administrator');
let D = db();

function renderStats() {
  document.getElementById('sUsers').innerText = D.users.length;
  document.getElementById('sBook').innerText = D.bookings.length;
  document.getElementById('sPend').innerText = D.bookings.filter(b => b.status === 'Pending').length;
  document.getElementById('sPack').innerText = D.packages.length;
  const rooms = D.hotels.reduce((n, h) => n + h.rooms.length, 0), veh = D.transports.reduce((n, t) => n + t.vehicles.length, 0);
  document.getElementById('provInfo').innerText = `${D.hotels.length} hotel(s) with ${rooms} room(s); ${D.transports.length} transport provider(s) with ${veh} vehicle(s).`;
}
const guides = () => D.users.filter(u => u.role === 'Tour Guide' && u.active);

/* ---------- users ---------- */
function userRow(u) {
  const tr = document.createElement('tr');                          // DOM CREATE
  tr.innerHTML = `<td>${u.name}</td><td>${u.email}</td><td>${u.role}</td><td class="st">${badge(u.active ? 'Active' : 'Inactive')}</td>`;
  const act = document.createElement('td');
  act.appendChild(btn(u.active ? 'Deactivate' : 'Activate', 'light', e => {
    u.active = !u.active; save(D);
    tr.querySelector('.st').innerHTML = badge(u.active ? 'Active' : 'Inactive');   // DOM UPDATE (innerHTML)
    e.target.innerText = u.active ? 'Deactivate' : 'Activate';                      // DOM UPDATE (innerText)
    fillGuideSelect();
  }));
  if (u.role !== 'Administrator') act.appendChild(btn('Remove', '', () => {
    if (!confirm('Remove ' + u.name + '?')) return;
    tr.parentNode.removeChild(tr);                                  // DOM DELETE (removeChild)
    D.users = D.users.filter(x => x.id !== u.id); save(D); renderStats(); renderGuides(); fillGuideSelect();
  }));
  tr.appendChild(act); return tr;
}
function renderUsers() { const b = document.getElementById('userBody'); b.innerHTML = ''; D.users.forEach(u => b.appendChild(userRow(u))); }

/* ---------- destinations (FORM 1) ---------- */
function destItem(d) {
  const li = document.createElement('li');
  li.innerHTML = `<span><strong>${d.name}</strong> — ${d.location}</span>`;
  li.appendChild(btn('Remove', '', () => {
    li.parentNode.removeChild(li);                                  // DOM DELETE
    D.destinations = D.destinations.filter(x => x.id !== d.id); save(D); fillDestSelect(); renderPacks();
  }));
  return li;
}
function renderDest() { const u = document.getElementById('destList'); u.innerHTML = ''; D.destinations.forEach(d => u.appendChild(destItem(d))); fillDestSelect(); }
function fillDestSelect() { document.getElementById('pDest').innerHTML = D.destinations.map(d => `<option value="${d.id}">${d.name}</option>`).join(''); }
document.getElementById('destForm').addEventListener('submit', e => {
  e.preventDefault();
  if (!need('dName', 'dLoc', 'dDesc')) return;
  const d = {id: uid('d'), name: val('dName'), location: val('dLoc'), desc: val('dDesc'), img: val('dImg') || 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=700'};
  D.destinations.push(d); save(D);
  document.getElementById('destList').appendChild(destItem(d));     // DOM CREATE → appendChild
  fillDestSelect(); e.target.reset(); toast('Destination added');
});

/* ---------- packages (FORM 2) ---------- */
function packRow(p) {
  const dest = byId(D.destinations, p.destId), tr = document.createElement('tr');
  tr.innerHTML = `<td>${p.title}</td><td>${dest ? dest.name : '-'}</td><td>${p.days}</td><td class="pr">${money(p.price)}</td>`;
  const act = document.createElement('td');
  act.appendChild(btn('Edit price', 'light', () => {
    const v = prompt('New price (৳):', p.price);
    if (v === null || isNaN(v) || +v <= 0) return;
    p.price = +v; save(D);
    tr.querySelector('.pr').innerText = money(p.price);             // DOM UPDATE (innerText)
  }));
  act.appendChild(btn('Remove', '', () => {
    tr.parentNode.removeChild(tr);                                  // DOM DELETE
    D.packages = D.packages.filter(x => x.id !== p.id); save(D); renderStats();
  }));
  tr.appendChild(act); return tr;
}
function renderPacks() { const b = document.getElementById('packBody'); b.innerHTML = ''; D.packages.forEach(p => b.appendChild(packRow(p))); }
document.getElementById('packForm').addEventListener('submit', e => {
  e.preventDefault();
  if (!need('pTitle', 'pDest', 'pDays', 'pPrice', 'pInc')) return;
  if (+val('pDays') < 1 || +val('pPrice') < 1) { toast('Days and price must be positive', true); return; }
  const p = {id: uid('p'), title: val('pTitle'), destId: val('pDest'), days: +val('pDays'), price: +val('pPrice'), inclusions: val('pInc')};
  D.packages.push(p); save(D);
  document.getElementById('packBody').appendChild(packRow(p));      // DOM CREATE
  renderStats(); e.target.reset(); toast('Package added');
});

/* ---------- bookings: confirm / cancel (DOM update) ---------- */
function bookRow(b) {
  const p = byId(D.packages, b.packageId) || {title: '-'}, tr = document.createElement('tr');
  const g = () => { const u = byId(D.users, b.guideId); return u ? u.name : '-'; };
  tr.innerHTML = `<td>${b.id}</td><td>${b.travelerName}</td><td>${p.title}</td><td>${b.date}</td><td>${b.people}</td><td class="st">${badge(b.status)}</td><td class="gd">${g()}</td>`;
  const act = document.createElement('td');
  const set = s => { b.status = s; if (s === 'Cancelled') { b.guideId = ''; b.tourStatus = ''; } save(D);
    tr.querySelector('.st').innerHTML = badge(s);                   // DOM UPDATE (innerHTML)
    tr.querySelector('.gd').innerText = g();                        // DOM UPDATE (innerText)
    renderStats(); fillAssignSelect(); };
  act.appendChild(btn('Confirm', '', () => set('Confirmed')));
  act.appendChild(btn('Cancel', 'light', () => set('Cancelled')));
  tr.appendChild(act); return tr;
}
function renderBookings() { const b = document.getElementById('bookBody'); b.innerHTML = ''; D.bookings.forEach(x => b.appendChild(bookRow(x))); fillAssignSelect(); }
function fillAssignSelect() {
  const ok = D.bookings.filter(b => b.status === 'Confirmed' && b.tourStatus !== 'Completed');
  document.getElementById('asBooking').innerHTML = ok.length ? ok.map(b => `<option value="${b.id}">${b.id} – ${b.travelerName}</option>`).join('') : '<option value="">No confirmed bookings</option>';
  fillGuideSelect();
}
function fillGuideSelect() { document.getElementById('asGuide').innerHTML = guides().map(u => `<option value="${u.id}">${u.name}</option>`).join('') || '<option value="">No guides</option>'; }
document.getElementById('assignForm').addEventListener('submit', e => {
  e.preventDefault();
  if (!need('asBooking', 'asGuide')) return;
  const b = byId(D.bookings, val('asBooking')); b.guideId = val('asGuide'); b.tourStatus = 'Assigned'; save(D);
  renderBookings(); toast('Guide assigned — visible in guide portal');
});

/* ---------- guides (FORM 4) ---------- */
function guideItem(u) {
  const li = document.createElement('li'); li.innerHTML = `<span>${u.name} · ${u.email} · ${u.phone}</span>`; return li;
}
function renderGuides() { const l = document.getElementById('guideList'); l.innerHTML = ''; D.users.filter(u => u.role === 'Tour Guide').forEach(u => l.appendChild(guideItem(u))); }
document.getElementById('guideForm').addEventListener('submit', e => {
  e.preventDefault();
  if (!need('gName', 'gPhone', 'gEmail', 'gPass')) return;
  if (!/^\S+@\S+\.\S+$/.test(val('gEmail'))) { toast('Invalid email', true); return; }
  if (D.users.some(u => u.email.toLowerCase() === val('gEmail').toLowerCase())) { toast('Email already used', true); return; }
  const u = {id: uid('u'), name: val('gName'), email: val('gEmail'), phone: val('gPhone'), password: document.getElementById('gPass').value, role: 'Tour Guide', active: true};
  D.users.push(u); save(D);
  document.getElementById('guideList').appendChild(guideItem(u));    // DOM CREATE
  document.getElementById('userBody').appendChild(userRow(u));       // DOM CREATE
  fillGuideSelect(); renderStats(); e.target.reset(); toast('Guide added');
});

/* ---------- website info (FORM 5) ---------- */
function annItem(a) {
  const li = document.createElement('li'); li.innerHTML = `<span>${a.text}</span>`;
  li.appendChild(btn('Remove', '', () => { li.parentNode.removeChild(li); D.announcements = D.announcements.filter(x => x.id !== a.id); save(D); }));  // DOM DELETE
  return li;
}
function showContact() { document.getElementById('contactView').innerText = `${D.contact.email} · ${D.contact.phone}`; }   // DOM UPDATE
document.getElementById('siteForm').addEventListener('submit', e => {
  e.preventDefault();
  if (!need('ctEmail', 'ctPhone')) return;
  D.contact = {email: val('ctEmail'), phone: val('ctPhone')};
  if (val('annText')) { const a = {id: uid('a'), text: val('annText')}; D.announcements.push(a); document.getElementById('annList').appendChild(annItem(a)); }
  save(D); showContact(); document.getElementById('annText').value = ''; toast('Website info saved');
});

if (me) {
  renderStats(); renderUsers(); renderDest(); renderPacks(); renderBookings(); renderGuides(); showContact();
  document.getElementById('ctEmail').value = D.contact.email; document.getElementById('ctPhone').value = D.contact.phone;
  D.announcements.forEach(a => document.getElementById('annList').appendChild(annItem(a)));
}
