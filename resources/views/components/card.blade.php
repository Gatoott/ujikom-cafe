@props(['pesanan'])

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