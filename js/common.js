/* ============ TRIPORA COMMON (shared data layer + helpers) ============ */
const DB_KEY = 'tripora_db', SESSION_KEY = 'tripora_session';
const SEED = {
  users: [
    {id:'u1', name:'Rafi Ahmed',  email:'traveler@tripora.com',  password:'1234',      phone:'01700000001', role:'Traveler',           active:true},
    {id:'u2', name:'Admin Tripora', email:'admin@tripora.com',   password:'admin123',  phone:'01700000002', role:'Administrator',      active:true},
    {id:'u3', name:'Karim Hossain', email:'guide@tripora.com',   password:'guide123',  phone:'01700000003', role:'Tour Guide',         active:true},
    {id:'u4', name:'Nusrat Jahan',  email:'hotel@tripora.com',   password:'hotel123',  phone:'01700000004', role:'Hotel Manager',      active:true},
    {id:'u5', name:'Salman Khan',   email:'transport@tripora.com', password:'transport123', phone:'01700000005', role:'Transport Provider', active:true},
    {id:'u6', name:'S. Ahmed',      email:'sahmed@mail.com',     password:'1234',      phone:'01800000006', role:'Traveler',           active:true}
  ],
  destinations: [
    {id:'d1', name:"Cox's Bazar", location:'Chattogram', desc:'Enjoy the sea and the long sandy beach.', img:'https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?w=700'},
    {id:'d2', name:'Bandarban',   location:'Chattogram Hill Tracts', desc:'Discover hills and green landscapes.', img:'https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=700'},
    {id:'d3', name:'Sundarbans',  location:'Khulna', desc:'Experience the mangrove forest.', img:'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?w=700'}
  ],
  packages: [
    {id:'p1', title:"Cox's Bazar Tour", destId:'d1', days:3, price:5000, inclusions:'Hotel, breakfast, sightseeing'},
    {id:'p2', title:'Bandarban Tour',   destId:'d2', days:2, price:4000, inclusions:'Hill trek, local guide, meals'},
    {id:'p3', title:'Sundarbans Tour',  destId:'d3', days:3, price:6500, inclusions:'Boat, forest permit, meals'}
  ],
  hotels: [
    {id:'h1', ownerId:'u4', name:'Sea Pearl Hotel', address:"Kolatoli, Cox's Bazar", phone:'01711111111', desc:'Beachside hotel with sea-view rooms.',
     rooms:[{id:'r1', type:'Deluxe Double', capacity:2, price:3500, available:true},{id:'r2', type:'Family Suite', capacity:4, price:6000, available:false}]}
  ],
  transports: [
    {id:'t1', ownerId:'u5',
     vehicles:[{id:'v1', type:'AC Bus', capacity:40, plate:'DHA-11-2233', available:true},{id:'v2', type:'Microbus', capacity:10, plate:'DHA-22-4455', available:true}],
     routes:[{id:'ro1', from:'Dhaka', to:"Cox's Bazar", fare:1200, vehicleId:'v1'},{id:'ro2', from:'Dhaka', to:'Bandarban', fare:900, vehicleId:'v2'}]}
  ],
  bookings: [
    {id:'TRP-001', travelerId:'u1', travelerName:'Rafi Ahmed', packageId:'p1', date:'2026-12-10', people:2, note:'', status:'Pending',   guideId:'', tourStatus:'', notes:[]},
    {id:'TRP-002', travelerId:'u6', travelerName:'S. Ahmed',   packageId:'p2', date:'2026-12-15', people:3, note:'', status:'Confirmed', guideId:'u3', tourStatus:'Assigned', notes:[]},
    {id:'TRP-000', travelerId:'u1', travelerName:'Rafi Ahmed', packageId:'p3', date:'2026-09-01', people:2, note:'', status:'Confirmed', guideId:'u3', tourStatus:'Completed', notes:['Great group, tour finished on time.']}
  ],
  itineraries: [],   // {id, userId, title, date, note}
  reviews: [],       // {id, userId, userName, bookingId, rating, text}
  availability: [],  // {id, guideId, date}
  announcements: [{id:'a1', text:'Winter tour packages are now open for booking!'}],
  contact: {email:'info@tripora.com', phone:'+880 1700-000000'}
};

function db() {
  let raw = localStorage.getItem(DB_KEY);
  if (!raw) { localStorage.setItem(DB_KEY, JSON.stringify(SEED)); raw = JSON.stringify(SEED); }
  return JSON.parse(raw);
}
function save(d) { localStorage.setItem(DB_KEY, JSON.stringify(d)); }
function uid(p) { return p + Date.now().toString(36) + Math.floor(Math.random() * 1000); }
function money(n) { return '৳ ' + Number(n).toLocaleString('en-US'); }
function byId(list, id) { return list.find(x => x.id === id); }

/* ---------- session / role guard ---------- */
function getSession() { try { return JSON.parse(sessionStorage.getItem(SESSION_KEY)); } catch (e) { return null; } }
function setSession(u) { sessionStorage.setItem(SESSION_KEY, JSON.stringify({id:u.id, name:u.name, role:u.role})); }
const ROLE_PAGE = {
  'Traveler':'traveler-dashboard.html', 'Administrator':'admin-dashboard.html', 'Tour Guide':'guide-dashboard.html',
  'Hotel Manager':'hotel-manager-dashboard.html', 'Transport Provider':'transport-provider-dashboard.html'
};
/* every portal page calls this: blocks other roles, wires logout + sidebar tabs */
function initPortal(role) {
  const s = getSession();
  if (!s || s.role !== role) { location.href = 'login.html'; return null; }
  document.getElementById('userName').innerText = s.name;
  document.getElementById('logoutBtn').onclick = () => { sessionStorage.removeItem(SESSION_KEY); location.href = 'login.html'; };
  const btns = document.querySelectorAll('.sidebar button');
  btns.forEach(b => b.onclick = () => {
    btns.forEach(x => x.classList.remove('active'));
    document.querySelectorAll('.panel-page').forEach(p => p.classList.remove('active'));
    b.classList.add('active');
    document.getElementById(b.dataset.panel).classList.add('active');
  });
  return s;
}

/* ---------- small DOM helpers ---------- */
function toast(msg, isError) {
  const t = document.createElement('div');           // DOM create
  t.className = 'toast' + (isError ? ' error' : '');
  t.innerText = msg;
  document.body.appendChild(t);
  setTimeout(() => t.parentNode && t.parentNode.removeChild(t), 2200);
}
function badge(text) { return `<span class="badge ${text}">${text}</span>`; }
function val(id) { return document.getElementById(id).value.trim(); }
function need(...ids) {          // simple required-field validation
  for (const id of ids) if (!val(id)) { toast('Please fill all required fields', true); document.getElementById(id).focus(); return false; }
  return true;
}
function td(html) { const c = document.createElement('td'); c.innerHTML = html; return c; }
function btn(label, cls, fn) { const b = document.createElement('button'); b.type = 'button'; b.className = 'mini ' + (cls || ''); b.innerText = label; b.onclick = fn; return b; }
