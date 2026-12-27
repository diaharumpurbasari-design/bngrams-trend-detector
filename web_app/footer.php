  </main>
</div>

<script>
(function () {
  var sidebar = document.getElementById('appSidebar');
  var backdrop = document.getElementById('sidebarBackdrop');

  window.openSidebar = function () {
    if (sidebar) sidebar.classList.add('open');
    if (backdrop) backdrop.classList.add('open');
  };

  window.closeSidebar = function () {
    if (sidebar) sidebar.classList.remove('open');
    if (backdrop) backdrop.classList.remove('open');
  };

  var clockEl = document.getElementById('liveClockWib');
  if (clockEl) {
    var months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    function pad(n) { return n < 10 ? '0' + n : String(n); }
    function updateClock() {
      var now = new Date();
      var utc = now.getTime() + now.getTimezoneOffset() * 60000;
      var wib = new Date(utc + 7 * 3600000);
      clockEl.textContent =
        pad(wib.getDate()) + ' ' + months[wib.getMonth()] + ' ' + wib.getFullYear() +
        ' · ' + pad(wib.getHours()) + ':' + pad(wib.getMinutes()) + ':' + pad(wib.getSeconds()) + ' WIB';
    }
    updateClock();
    setInterval(updateClock, 1000);
  }
})();
</script>

</body>
</html>
