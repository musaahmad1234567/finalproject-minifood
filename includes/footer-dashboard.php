<?php
// includes/footer-dashboard.php
?>
<footer class="app-footer">
<div class="float-end d-none d-sm-inline">MiniFood Admin Panel</div>
<strong>© 2025 MiniFood.</strong> All Rights Reserved.
</footer>


</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/dist/js/adminlte.js"></script>
<script>
    
function toggleLocationDropdown() {
  const dropdown = document.getElementById("locationDropdown");
  dropdown.style.display = (dropdown.style.display === "block") ? "none" : "block";
}

function getCurrentLocation() {
  if (!navigator.geolocation) {
    alert("Browser tidak mendukung Geolocation.");
    return;
  }

  navigator.geolocation.getCurrentPosition(
    function(position) {
      const lat = position.coords.latitude;
      const lon = position.coords.longitude;

      // Masukkan ke input
      document.getElementById("locationInput").value = `Lat: ${lat.toFixed(5)}, Lon: ${lon.toFixed(5)}`;

      // Tutup dropdown
      document.getElementById("locationDropdown").style.display = "none";

      // OPTIONAL → jika mau auto send ke server
      // window.location.href = "resto_terdekat.php?lat=" + lat + "&lon=" + lon;
    },
    function(error) {
      alert("Gagal mengambil lokasi. Pastikan GPS aktif.");
    }
  );
}
</script>
</body>
</html>
