import Swal from 'sweetalert2'

window.Swal = Swal;

window.tampilNotif = function(pesan, sukses) {
    Swal.fire({
        title: sukses ? 'Berhasil!' : 'Gagal!',
        text: pesan,
        icon: sukses ? 'success' : 'error',
        color: '#000000',
        confirmButtonText: 'Oke',
        confirmButtonColor: '#FFD900'
    })
}

window.konfirmasiLogout = function() {
    Swal.fire({
        title: 'Yakin ingin logout?',
        text: 'Kamu akan keluar dari akun ini.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Logout',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('form-logout').submit();
        }
    });
}