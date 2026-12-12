    </div>
  </main>
</div>
<script>
var menuBtn = document.getElementById('menuBtn');
if (menuBtn) {
  menuBtn.addEventListener('click', function () {
    document.getElementById('sidebar').classList.toggle('open');
  });
}
// Top search filters item cards, inbox messages and activity rows on this page.
var searchBox = document.getElementById('globalSearch');
if (searchBox) {
  searchBox.addEventListener('input', function () {
    var q = this.value.trim().toLowerCase();
    document.querySelectorAll('.item, .msg, .act').forEach(function (el) {
      el.style.display = (!q || el.textContent.toLowerCase().includes(q)) ? '' : 'none';
    });
  });
}
// Live unread badge: checks every 5 seconds
setInterval(function () {
  fetch('api/unread_count.php')
    .then(r => r.json())
    .then(d => {
      document.querySelectorAll('.badge-live').forEach(function (b) {
        b.textContent = d.count;
        b.setAttribute('data-n', d.count);
      });
    })
    .catch(() => {});
}, 5000);
</script>
</body>
</html>
