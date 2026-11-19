<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antrian Pesanan - Kafe Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex h-screen bg-neutral-100">

    <x-sidebar/>

    <x-notif/>
 
    <main class="flex-1 p-8 overflow-y-auto">
        <h2 class="text-2xl font-bold mb-6">Antrian Pesanan Kasir</h2>

        <div class="flex gap-3 mb-6">
            <input id="cari" type="text" placeholder="Cari pesanan..." oninput="filterPesanan()"
                class="flex-1 border border-neutral-300 bg-white px-4 py-2 rounded-xl">

            @foreach (['baru' => 'Baru', 'proses' => 'Proses', 'selesai' => 'Selesai', 'batal' => 'Dibatalkan'] as $nilai => $label)
                <button data-status="{{ $nilai }}" onclick="pilihStatus('{{ $nilai }}')"
                    class="btn-status px-5 py-2 rounded-xl font-semibold bg-white cursor-pointer">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <div class="flex justify-between items-center mb-4">
            <h3 class="font-semibold">Daftar Pesanan</h3>

            <button
                onclick="refreshAntrian()"
                id="btn-refresh"
                class="px-4 py-2 bg-neutral-800 text-white rounded-xl cursor-pointer"
            >
                ↻ Refresh Antrian
            </button>
        </div>

        <div class="grid grid-cols-3 gap-4" id="daftar-pesanan">
            @foreach ($pesanans as $pesanan)
                <x-card :pesanan="$pesanan"/>
            @endforeach
        </div>

        <p id="kosong" class="hidden text-neutral-400">Tidak ada pesanan.</p>
    </main>

    <script>
        let statusAktif = localStorage.getItem('statusAktif') || 'baru'

        function pilihStatus(status) {
            statusAktif = status
            localStorage.setItem('statusAktif', status)
            filterPesanan()
        }

        function filterPesanan() {
            let kata = document.getElementById('cari').value.toLowerCase()

            document.querySelectorAll('.kartu-pesanan').forEach(kartu => {
                let cocok = kartu.dataset.status === statusAktif && kartu.dataset.kode.includes(kata)
                kartu.classList.toggle('hidden', !cocok)
            })

            document.querySelectorAll('.btn-status').forEach(tombol => {
                let aktif = tombol.dataset.status === statusAktif
                tombol.classList.toggle('bg-neutral-800', aktif)
                tombol.classList.toggle('text-yellow-400', aktif)
                tombol.classList.toggle('bg-white', !aktif)
            })

            document.getElementById('kosong').classList.toggle('hidden', document.querySelector('.kartu-pesanan:not(.hidden)') !== null)
        }

        async function refreshAntrian() {
            const tombol = document.getElementById('btn-refresh');
            const daftar = document.getElementById('daftar-pesanan');

            tombol.disabled = true;
            tombol.textContent = 'Memuat...';

            try {
                const response = await fetch(
                    "{{ route('kasir.refresh') }}"
                );

                if (!response.ok) {
                    throw new Error('Gagal mengambil data pesanan');
                }

                daftar.innerHTML = await response.text();

                filterPesanan();

            } catch (error) {
                console.error(error);
                alert('Gagal memperbarui antrian pesanan.');
            } finally {
                tombol.disabled = false;
                tombol.textContent = '↻ Refresh Antrian';
            }
        }

        

        filterPesanan()
    </script>
</body>
</html>