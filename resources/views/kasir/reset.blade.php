<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pelanggan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex h-screen bg-neutral-100">
    <x-notif/>

    <x-sidebar/>
    
    <main class="flex-1 p-8 overflow-y-auto">
        <h1 class="text-xl font-bold mb-4">Kelola Pelanggan & Reset Password</h1>

        <input type="text"
        id="cari-hp"
        placeholder="Cari berdasarkan nomor WhatsApp / HP..."
        class="w-full max-w-md border-2 border-black bg-white px-4 py-3 text-sm mb-4">

        <div class="bg-white border border-gray-300">
            <table class="w-full text-left">
                <thead class="bg-neutral-800">
                    <tr>
                        <th class="px-6 py-3 text-xs font-bold text-yellow-400 uppercase">Nomor WhatsApp / HP</th>
                        <th class="px-6 py-3 text-xs font-bold text-yellow-400 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pelanggans as $pelanggan)
                        <tr class="baris-pelanggan border-b border-gray-200 even:bg-gray-50"
                            data-hp="{{ $pelanggan->no_hp }}">
                            <td class="px-6 py-4 text-lg text-gray-700">{{ $pelanggan->no_hp }}</td>
                            <td class="px-6 py-4">
                                <form action="/reset-password/{{ $pelanggan->id }}" method="post" onsubmit="konfirmasi(event, 'Ganti Password Pelanggan', 'Yakin ingin mengganti password pelanggan ini?', 'warning')">
                                    @csrf
                                    @method('PUT')

                                    <button class="bg-primary text-center p-2 w-1/4 font-semibold rounded-lg cursor-pointer">Reset Password</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach

                    <tr id="baris-kosong" class="hidden">
                        <td colspan="2" class="px-6 py-6 text-sm text-center text-gray-500">
                            Nomor tidak ditemukan.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </main>

    <script>
        const inputCari = document.getElementById('cari-hp');
        const barisKosong = document.getElementById('baris-kosong');

        inputCari.addEventListener('input', function () {
            const kataKunci = inputCari.value;
            let adaYangCocok = false;

            document.querySelectorAll('.baris-pelanggan').forEach(function (baris) {
                const cocok = baris.dataset.hp.includes(kataKunci);
                baris.classList.toggle('hidden', !cocok);
                if (cocok) adaYangCocok = true;
            });

            barisKosong.classList.toggle('hidden', adaYangCocok);
        });
    </script>
</body>
</html>