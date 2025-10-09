$(document).ready(function() {
  $('#frmdata').on('submit', function(e) {
    e.preventDefault(); // cegah reload halaman

    $.ajax({
      url: 'validasi.php',         // file php tujuan
      type: 'POST',             // metode
      data: $(this).serialize(),// ambil semua data form
      success: function(response) {
        window.location.href = 'dashboard.php'; // redirect ke dashboard
      },
      error: function() {
        $('#status').html('❌ Terjadi kesalahan saat mengirim data.');
      }
    });
  });
});