// Sidebar panel switching (plain JavaScript, no AJAX).
// The server decides which panel is open after a form is saved.
document.querySelectorAll('.sidebar button').forEach(function (btn) {
  btn.addEventListener('click', function () {
    document.querySelectorAll('.sidebar button').forEach(function (b) { b.classList.remove('active'); });
    document.querySelectorAll('.panel-page').forEach(function (p) { p.classList.remove('active'); });
    btn.classList.add('active');
    document.getElementById(btn.getAttribute('data-panel')).classList.add('active');
  });
});
