</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.querySelectorAll('.btn-hapus').forEach(function (btn) {
    btn.addEventListener('click', function (ev) {
        ev.preventDefault();
        var form = btn.closest('form');
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data "' + btn.dataset.nama + '" akan dihapus permanen.',
            icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal'
        }).then(function (r) { if (r.isConfirmed) form.submit(); });
    });
});
<?php
if (isset($_SESSION['flash'])) {
    $f = $_SESSION['flash']; unset($_SESSION['flash']);
    echo "Swal.fire({icon:" . json_encode($f['tipe']) . ",title:" . json_encode($f['tipe']=='success'?'Berhasil':'Gagal') . ",text:" . json_encode($f['pesan']) . ",timer:2500});\n";
}
if (!empty($error)) echo "Swal.fire({icon:'error',title:'Gagal',text:" . json_encode($error) . "});\n";
?>
</script>
<?php if (!empty($extra_js)) echo $extra_js; ?>
</body></html>
