@if (session('success'))
    <script>
        Swal.fire({
            title: 'Berhasil!',
            text: @json(session('success')),
            icon: 'success',
        });
    </script>
@endif

@if (session('error'))
    <script>
        Swal.fire({
            title: 'Gagal!',
            text: @json(session('error')),
            icon: 'error',
        });
    </script>
@endif