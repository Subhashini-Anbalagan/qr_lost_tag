    </div>
  </main>
</div>
<script>
document.getElementById('menuBtn').addEventListener('click', function () {
  document.getElementById('sidebar').classList.toggle('open');
});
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