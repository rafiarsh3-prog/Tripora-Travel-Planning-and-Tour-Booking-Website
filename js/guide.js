/* ============ TOUR GUIDE PORTAL ============ */
const me = initPortal('Tour Guide');
let D = db();
const myTours = () => D.bookings.filter(b => b.guideId === me.id && b.status === 'Confirmed');

function renderCounts() {
  const t = myTours();
  document.getElementById('cAss').innerText = t.filter(x => x.tourStatus === 'Assigned').length;
  document.getElementById('cOn').innerText = t.filter(x => x.tourStatus === 'Ongoing').length;
  document.getElementById('cDone').innerText = t.filter(x => x.tourStatus === 'Completed').length;
}
function tourRow(b) {
  const p = byId(D.packages, b.packageId) || {title: '-'}, tr = document.createElement('tr');   // DOM CREATE
  tr.id = 'tour-' + b.id;
  tr.innerHTML = `<td>${b.id}</td><td>${p.title}</td><td>${b.date}</td><td>${b.people}</td><td class="st">${badge(b.tourStatus)}</td>`;
  const act = document.createElement('td');
  act.appendChild(btn('View', 'light', () => {
    const dest = byId(D.destinations, p.destId) || {name: '-', location: '-'};
    document.getElementById('tourDetail').innerHTML =                // DOM UPDATE (innerHTML)
      `<strong>${p.title}</strong><br>Destination: ${dest.name} (${dest.location})<br>Date: ${b.date} · Travelers: ${b.people} · Days: ${p.days || '-'}<br>Traveler: ${b.travelerName}<br>Inclusions: ${p.inclusions || '-'}<br>Special request: ${b.note || 'None'}`;
  }));
  tr.appendChild(act); return tr;
}
function renderTours() {
  const body = document.getElementById('tourBody'); body.innerHTML = '';
  const t = myTours(); t.forEach(b => body.appendChild(tourRow(b)));
  if (!t.length) body.innerHTML = '<tr><td colspan="6">No tours assigned yet.</td></tr>';
  const opts = t.map(b => `<option value="${b.id}">${b.id} – ${(byId(D.packages, b.packageId) || {}).title}</option>`).join('') || '<option value="">No tours</option>';
  document.getElementById('stTour').innerHTML = opts; document.getElementById('ntTour').innerHTML = opts;
  renderCounts();
}

/* FORM 1: tour status */
document.getElementById('statusForm').addEventListener('submit', e => {
  e.preventDefault();
  if (!need('stTour')) return;
  const b = byId(D.bookings, val('stTour')); b.tourStatus = val('stVal'); save(D);
  document.querySelector('#tour-' + b.id + ' .st').innerHTML = badge(b.tourStatus);   // DOM UPDATE (innerHTML)
  renderCounts(); toast('Tour marked ' + b.tourStatus);
});

/* FORM 2: notes (create / delete) */
function noteItem(b, text) {
  const li = document.createElement('li');                           // DOM CREATE
  const s = document.createElement('span'); s.innerText = `${b.id}: ${text}`; li.appendChild(s);
  li.appendChild(btn('Delete', '', () => {
    li.parentNode.removeChild(li);                                   // DOM DELETE (removeChild)
    b.notes = b.notes.filter(n => n !== text); save(D);
  }));
  return li;
}
function renderNotes() { const l = document.getElementById('noteList'); l.innerHTML = ''; myTours().forEach(b => (b.notes || []).forEach(n => l.appendChild(noteItem(b, n)))); }
document.getElementById('noteForm').addEventListener('submit', e => {
  e.preventDefault();
  if (!need('ntTour', 'ntText')) return;
  const b = byId(D.bookings, val('ntTour')); b.notes = b.notes || []; b.notes.push(val('ntText')); save(D);
  document.getElementById('noteList').appendChild(noteItem(b, val('ntText')));   // DOM CREATE → appendChild
  document.getElementById('ntText').value = ''; toast('Note added');
});

/* FORM 3: availability (create / delete) */
function availItem(a) {
  const li = document.createElement('li'); li.innerHTML = `<span>${a.date}</span>`;
  li.appendChild(btn('Remove', '', () => { li.parentNode.removeChild(li); D.availability = D.availability.filter(x => x.id !== a.id); save(D); }));   // DOM DELETE
  return li;
}
document.getElementById('availForm').addEventListener('submit', e => {
  e.preventDefault();
  if (!need('avDate')) return;
  if (D.availability.some(a => a.guideId === me.id && a.date === val('avDate'))) { toast('Date already added', true); return; }
  const a = {id: uid('av'), guideId: me.id, date: val('avDate')}; D.availability.push(a); save(D);
  document.getElementById('availList').appendChild(availItem(a));   // DOM CREATE
  e.target.reset(); toast('Date added');
});

/* FORM 4: profile (DOM update innerText) */
function showProfile() {
  const u = byId(D.users, me.id);
  document.getElementById('pfName').value = u.name; document.getElementById('pfPhone').value = u.phone;
  document.getElementById('profCard').innerText = `${u.name} · ${u.email} · ${u.phone}`;
}
document.getElementById('profForm').addEventListener('submit', e => {
  e.preventDefault();
  if (!need('pfName', 'pfPhone')) return;
  const u = byId(D.users, me.id); u.name = val('pfName'); u.phone = val('pfPhone'); save(D); setSession(u);
  document.getElementById('userName').innerText = u.name;           // DOM UPDATE (innerText)
  document.getElementById('profCard').innerText = `${u.name} · ${u.email} · ${u.phone}`;
  toast('Profile saved');
});

if (me) {
  renderTours(); renderNotes(); showProfile();
  D.availability.filter(a => a.guideId === me.id).forEach(a => document.getElementById('availList').appendChild(availItem(a)));
}
