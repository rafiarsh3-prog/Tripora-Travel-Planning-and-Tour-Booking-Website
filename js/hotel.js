/* ============ HOTEL MANAGER PORTAL ============ */
const me = initPortal('Hotel Manager');
let D = db();
let hotel = me && D.hotels.find(h => h.ownerId === me.id);
if (me && !hotel) { hotel = {id: uid('h'), ownerId: me.id, name: '', address: '', phone: '', desc: '', rooms: []}; D.hotels.push(hotel); save(D); }

/* FORM 1: hotel profile — DOM UPDATE (innerHTML) */
function showHotel() {
  document.getElementById('hotelCard').innerHTML = hotel.name
    ? `<strong>${hotel.name}</strong><br>${hotel.address}<br>${hotel.phone}<br>${hotel.desc}` : 'No hotel information yet.';
  document.getElementById('hName').value = hotel.name; document.getElementById('hPhone').value = hotel.phone;
  document.getElementById('hAddr').value = hotel.address; document.getElementById('hDesc').value = hotel.desc;
}
document.getElementById('hotelForm').addEventListener('submit', e => {
  e.preventDefault();
  if (!need('hName', 'hPhone', 'hAddr', 'hDesc')) return;
  hotel.name = val('hName'); hotel.phone = val('hPhone'); hotel.address = val('hAddr'); hotel.desc = val('hDesc'); save(D);
  document.getElementById('hotelCard').innerHTML = `<strong>${hotel.name}</strong><br>${hotel.address}<br>${hotel.phone}<br>${hotel.desc}`;  // DOM UPDATE
  toast('Hotel information saved');
});

/* FORM 2: rooms — create / update / delete rows */
function roomRow(r) {
  const tr = document.createElement('tr');                           // DOM CREATE
  tr.innerHTML = `<td>${r.type}</td><td>${r.capacity}</td><td class="pr">${money(r.price)}</td><td class="st">${badge(r.available ? 'Available' : 'Unavailable')}</td>`;
  const act = document.createElement('td');
  act.appendChild(btn('Toggle availability', 'light', () => {
    r.available = !r.available; save(D);
    tr.querySelector('.st').innerHTML = badge(r.available ? 'Available' : 'Unavailable');   // DOM UPDATE (innerHTML)
  }));
  act.appendChild(btn('Edit price', 'light', () => {
    const v = prompt('New price per night (৳):', r.price);
    if (v === null || isNaN(v) || +v <= 0) return;
    r.price = +v; save(D);
    tr.querySelector('.pr').innerText = money(r.price);              // DOM UPDATE (innerText)
  }));
  act.appendChild(btn('Delete', '', () => {
    tr.parentNode.removeChild(tr);                                   // DOM DELETE (removeChild)
    hotel.rooms = hotel.rooms.filter(x => x.id !== r.id); save(D);
  }));
  tr.appendChild(act); return tr;
}
document.getElementById('roomForm').addEventListener('submit', e => {
  e.preventDefault();
  if (!need('rType', 'rCap', 'rPrice')) return;
  if (+val('rCap') < 1 || +val('rPrice') < 1) { toast('Capacity and price must be positive', true); return; }
  const r = {id: uid('r'), type: val('rType'), capacity: +val('rCap'), price: +val('rPrice'), available: val('rAvail') === '1'};
  hotel.rooms.push(r); save(D);
  document.getElementById('roomBody').appendChild(roomRow(r));       // DOM CREATE → appendChild
  e.target.reset(); toast('Room added');
});
if (me) { showHotel(); hotel.rooms.forEach(r => document.getElementById('roomBody').appendChild(roomRow(r))); }
