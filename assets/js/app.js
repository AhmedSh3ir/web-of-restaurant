document.getElementById('themeBtn').addEventListener('click', function () {
  var cur = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
  document.documentElement.setAttribute('data-theme', cur);
  localStorage.setItem('theme', cur);
});
document.getElementById('burger').addEventListener('click', function () {
  document.getElementById('links').classList.toggle('open');
});
