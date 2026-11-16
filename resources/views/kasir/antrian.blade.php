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

        <div class="grid grid-cols-3 gap-4">
            @foreach ($pesanans as $pesanan)
                <div class="kartu-pesanan bg-white rounded-2xl shadow p-5" data-kode="{{ strtolower($pesanan->kode_pesanan) }}" data-status="{{ $pesanan->status }}">
                    <h3 class="text-xl font-bold">#{{ $pesanan->kode_pesanan }}</h3>
                    <p class="text-sm font-semibold text-neutral-500 mt-1 pb-3 border-b">
                        Meja {{ $pesanan->no_meja }} • {{ $pesanan->metode_bayar === 'qris' ? 'QRIS' : 'Tunai' }} • {{ $pesanan->created_at->format('H:i') }} WIB
                    </p>

                    <p class="text-sm mt-3">
                        {{ $pesanan->details->map(fn ($d) => $d->jumlah . 'x ' . $d->menu->nama_menu)->join(', ') }}
                    </p>

                    <p class="text-lg font-bold mt-3">Total: Rp {{ number_format($pesanan->total_akhir, 0, ',', '.') }}</p>

                    <div class="flex gap-3 mt-4 text-center">
                        @if ($pesanan->status === 'baru')
                            <form action="/batal/pesanan/{{ $pesanan->id }}" method="POST" onsubmit="return konfirmasi(event, 'Batalkan pesanan?', 'Yakin ingin membatalkan pesanan ini?', 'warning')" class="flex-1">
                                @csrf
                                @method('PUT')
                                <button class="w-full py-2 rounded-xl border border-red-600 text-red-600 font-semibold cursor-pointer">Batalkan</button>
                            </form>
                        @endif

                        @if ($pesanan->status === 'batal' || $pesanan->status === 'selesai')
                                <a href="/struk/{{ $pesanan->kode_pesanan }}" class="w-full py-2 rounded-xl border font-semibold cursor-pointer">Lihat Struk</a>
                        @endif

                        @if (in_array($pesanan->status, ['baru', 'proses']))
                            <form action="/update/pesanan/{{ $pesanan->id }}" method="POST"
                                onsubmit="return konfirmasi(
                                    event,
                                    '{{ $pesanan->status === 'baru' ? 'Bayar pesanan?' : 'Selesaikan pesanan?' }}',
                                    '{{ $pesanan->status === 'baru' ? 'Yakin ingin membayar pesanan ini?' : 'Yakin ingin menyelesaikan pesanan ini?' }}',
                                    'question'
                                )"
                                class="flex-1">

                                @csrf
                                @method('PUT')

                                <button type="submit" class="w-full py-2 rounded-xl bg-yellow-400 font-bold cursor-pointer">
                                    {{ $pesanan->status === 'baru' ? 'Bayar' : 'Selesaikan' }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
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

        

        filterPesanan()
    </script>
</body>
</html>