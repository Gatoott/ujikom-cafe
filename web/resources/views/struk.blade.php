<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #{{ $pesanan->kode_pesanan }}</title>

    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto bg-white border-2 border-black mt-10">

        <div class="bg-neutral-800 px-5 py-3">
            <h3 class="text-sm font-bold text-yellow-400">Struk Resmi Kasir • Cafe Senja</h3>
        </div>

        <div class="p-5">
            <h2 class="text-xl font-extrabold">KODE: #{{ $pesanan->kode_pesanan }}</h2>
            <p class="mt-1 text-xs text-gray-500">
                Meja {{ $pesanan->no_meja }} • {{ $pesanan->created_at->format('d M Y, H:i') }} WIB
            </p>

            <p class="mt-2 text-xs text-gray-600">
                Metode Pembayaran: <span class="font-bold text-black">{{ strtoupper($pesanan->metode_bayar) }}</span>
            </p>

            <div class="border-b my-3"></div>

            @foreach ($pesanan->details as $detail)
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <p class="text-sm font-bold">{{ $detail->menu->nama_menu }}</p>
                        <p class="text-xs text-gray-600 mt-0.5">
                            {{ $detail->jumlah }} x Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                        </p>
                    </div>

                    <span class="text-sm font-bold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                </div>
            @endforeach

            <div class="border-b my-4"></div>

            <div class="text-xs text-gray-600">
                <div class="flex justify-between mt-2">
                    <p>Subtotal</p>
                    <p>Rp {{ number_format($pesanan->subtotal, 0, ',', '.') }}</p>
                </div>
                @if ($pesanan->diskon > 0)
                    <div class="flex justify-between mt-2">
                        <p>Promo Happy Hour - Minuman (20%)</p>
                        <p>- Rp {{ number_format($pesanan->diskon, 0, ',', '.') }}</p>
                    </div>
                    <div class="flex justify-between mt-2">
                        <p>Subtotal Setelah Diskon</p>
                        <p>Rp {{ number_format($pesanan->subtotal - $pesanan->diskon, 0, ',', '.') }}</p>
                    </div>
                @endif
                <div class="flex justify-between mt-2">
                    <p>Layanan (5%)</p>
                    <p>Rp {{ number_format($pesanan->biaya_service, 0, ',', '.') }}</p>
                </div>
                <div class="flex justify-between mt-2">
                    <p>Pajak (10%)</p>
                    <p>Rp {{ number_format($pesanan->pajak, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="flex justify-between items-center border-t-2 border-black mt-4 pt-3">
                <p class="font-extrabold">TOTAL BAYAR</p>
                <p class="font-extrabold text-lg">Rp {{ number_format($pesanan->total_akhir, 0, ',', '.') }}</p>
            </div>

            <a href="/pesanan"
               class="block text-center w-full border-2 border-black bg-white py-2.5 mt-8 text-sm font-bold hover:bg-gray-100">
                Kembali
            </a>
        </div>
    </div>
</body>
</html>