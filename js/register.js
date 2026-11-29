document.getElementById('regForm').addEventListener('submit', e => {
  e.preventDefault();
  const err = document.getElementById('regErr'), d = db();
  const pass = document.getElementById('rPass').value;
  if (!val('rName') || !val('rEmail') || !val('rPhone') || !pass) { err.innerText = 'All fields are required.'; return; }
  if (!/^\S+@\S+\.\S+$/.test(val('rEmail'))) { err.innerText = 'Enter a valid email.'; return; }
  if (pass.length < 4) { err.innerText = 'Password must be at least 4 characters.'; return; }
  if (pass !== document.getElementById('rPass2').value) { err.innerText = 'Passwords do not match.'; return; }
  if (d.users.some(u => u.email.toLowerCase() === val('rEmail').toLowerCase())) { err.innerText = 'Email already registered.'; return; }
  d.users.push({id: uid('u'), name: val('rName'), email: val('rEmail'), phone: val('rPhone'), password: pass, role: 'Traveler', active: true});
  save(d); toast('Account created. Redirecting to login...');
  setTimeout(() => location.href = 'login.html', 1200);
});
