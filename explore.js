document.getElementById('searchForm').addEventListener('submit', function (e) {
  var q = document.getElementById('q').value.trim();
  var msg = document.getElementById('clientMsg');
  if (q.length > 50) {
    e.preventDefault();
    msg.textContent = 'عبارة البحث طويلة، اكتبي أقل من 50 حرفًا.';
    msg.hidden = false;
  }
});