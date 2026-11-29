document.getElementById('loginForm').addEventListener('submit', e => {
  e.preventDefault();
  const err = document.getElementById('loginErr');
  const email = val('email').toLowerCase(), pass = document.getElementById('password').value, role = val('role');
  if (!email || !pass) { err.innerText = 'Email and password are required.'; return; }
  const u = db().users.find(x => x.email.toLowerCase() === email && x.password === pass && x.role === role);
  if (!u) { err.innerText = 'Invalid email, password or role.'; return; }
  if (!u.active) { err.innerText = 'This account is deactivated. Contact the administrator.'; return; }
  setSession(u);
  location.href = ROLE_PAGE[u.role];            // open that actor's portal
});
