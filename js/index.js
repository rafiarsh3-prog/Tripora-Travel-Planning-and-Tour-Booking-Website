// Show latest announcement + contact info set by the Administrator
const d = db();
if (d.announcements.length) {
  const a = document.getElementById('announce');
  a.innerText = d.announcements[d.announcements.length - 1].text;   // DOM update
  a.style.display = 'block';
}
document.getElementById('contactLine').innerText = '© 2026 Tripora · ' + d.contact.email + ' · ' + d.contact.phone;
