/* ============ TRANSPORT PROVIDER PORTAL ============ */
const me = initPortal('Transport Provider');
let D = db();
let tp = me && D.transports.find(t => t.ownerId === me.id);
if (me && !tp) { tp = {id: uid('t'), ownerId: me.id, vehicles: [], routes: []}; D.transports.push(tp); save(D); }

function fillVehSelect() {
  document.getElementById('rVeh').innerHTML = tp.vehicles.map(v => `<option value="${v.id}">${v.type} (${v.plate})</option>`).join('') || '<option value="">Add a vehicle first</option>';
}
/* FORM 1: vehicles — create / update / delete */
function vehRow(v) {
  const tr = document.createElement('tr');                           // DOM CREATE
  tr.innerHTML = `<td>${v.type}</td><td>${v.capacity}</td><td>${v.plate}</td><td class="st">${badge(v.available ? 'Available' : 'Unavailable')}</td>`;
  const act = document.createElement('td');
  act.appendChild(btn('Toggle availability', 'light', () => {
    v.available = !v.available; save(D);
    tr.querySelector('.st').innerHTML = badge(v.available ? 'Available' : 'Unavailable');   // DOM UPDATE (innerHTML)
  }));
  act.appendChild(btn('Delete', '', () => {
    if (tp.routes.some(r => r.vehicleId === v.id) && !confirm('Routes using this vehicle will also be removed. Continue?')) return;
    tr.parentNode.removeChild(tr);                                   // DOM DELETE (removeChild)
    tp.vehicles = tp.vehicles.filter(x => x.id !== v.id); tp.routes = tp.routes.filter(r => r.vehicleId !== v.id); save(D);
    fillVehSelect(); renderRoutes();
  }));
  tr.appendChild(act); return tr;
}
document.getElementById('vehForm').addEventListener('submit', e => {
  e.preventDefault();
  if (!need('vType', 'vCap', 'vPlate')) return;
  if (+val('vCap') < 1) { toast('Capacity must be positive', true); return; }
  const v = {id: uid('v'), type: val('vType'), capacity: +val('vCap'), plate: val('vPlate'), available: val('vAvail') === '1'};
  tp.vehicles.push(v); save(D);
  document.getElementById('vehBody').appendChild(vehRow(v));         // DOM CREATE → appendChild
  fillVehSelect(); e.target.reset(); toast('Vehicle added');
});

/* FORM 2: routes & fares — create / update / delete */
function routeRow(r) {
  const v = byId(tp.vehicles, r.vehicleId) || {type: '-'}, tr = document.createElement('tr');
  tr.innerHTML = `<td>${r.from} → ${r.to}</td><td>${v.type}</td><td class="fare">${money(r.fare)}</td>`;
  const act = document.createElement('td');
  act.appendChild(btn('Edit fare', 'light', () => {
    const n = prompt('New fare per person (৳):', r.fare);
    if (n === null || isNaN(n) || +n <= 0) return;
    r.fare = +n; save(D);
    tr.querySelector('.fare').innerText = money(r.fare);             // DOM UPDATE (innerText)
  }));
  act.appendChild(btn('Delete', '', () => {
    tr.parentNode.removeChild(tr);                                   // DOM DELETE
    tp.routes = tp.routes.filter(x => x.id !== r.id); save(D);
  }));
  tr.appendChild(act); return tr;
}
function renderRoutes() { const b = document.getElementById('routeBody'); b.innerHTML = ''; tp.routes.forEach(r => b.appendChild(routeRow(r))); }
document.getElementById('routeForm').addEventListener('submit', e => {
  e.preventDefault();
  if (!need('rFrom', 'rTo', 'rFare', 'rVeh')) return;
  if (val('rFrom').toLowerCase() === val('rTo').toLowerCase()) { toast('From and To must differ', true); return; }
  const r = {id: uid('ro'), from: val('rFrom'), to: val('rTo'), fare: +val('rFare'), vehicleId: val('rVeh')};
  tp.routes.push(r); save(D);
  document.getElementById('routeBody').appendChild(routeRow(r));     // DOM CREATE
  e.target.reset(); toast('Route added');
});
if (me) { fillVehSelect(); tp.vehicles.forEach(v => document.getElementById('vehBody').appendChild(vehRow(v))); renderRoutes(); }
