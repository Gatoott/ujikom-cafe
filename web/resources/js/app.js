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

window.konfirmasi = function(event, judul, pesan, icon) {
    event.preventDefault();

    const form = event.currentTarget;

    Swal.fire({
        title: judul,
        text: pesan,
        icon: icon,
        showCancelButton: true,
        confirmButtonText: 'Ya',
        cancelButtonText: 'Kembali',
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
}

const notif = document.getElementById('notif');

if (notif) {
    if (notif.dataset.success) {
        window.tampilNotif(notif.dataset.success, true);
    }

    if (notif.dataset.error) {
        window.tampilNotif(notif.dataset.error, false);
    }
}