<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pemesanan Menu - Kafe Senja</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex h-screen bg-neutral-100">

    <aside class="w-64 bg-neutral-800 text-white p-4 flex flex-col">
        <div class="mb-8 px-2">
            <h1 class="text-2xl font-bold text-yellow-400">Kafe Senja</h1>
            <p class="text-sm">Kasir</p>
        </div>

        <nav class="flex flex-col gap-2 font-semibold">
            <a href="/kasir" class="bg-yellow-400 text-black px-4 py-3 rounded-xl">Pemesanan Menu</a>
            <a href="/pesanan" class="px-4 py-3">Antrian Pesanan</a>
            <a href="#" class="px-4 py-3">Reset Password</a>
        </nav>

        <div class="mt-auto flex flex-col gap-3">
            <button class="bg-neutral-600 py-3 rounded-xl text-sm font-semibold cursor-pointer">Ganti Password</button>
            <button class="bg-red-600 py-3 rounded-xl text-sm font-semibold cursor-pointer">Logout</button>
        </div>
    </aside>

    <main class="flex-1 p-8 overflow-y-auto">
        <h2 class="text-2xl font-bold mb-6">Pemesanan Menu</h2>

        <div id="notif" class="hidden"></div>

        <div class="flex gap-3 mb-6">
            <input id="cari" type="text" placeholder="Cari menu..." oninput="filterMenu()"
                class="flex-1 border border-neutral-300 bg-white px-4 py-2 rounded-xl">

            <button onclick="pilihKategori('semua', this)" class="btn-kategori px-5 py-2 rounded-xl font-semibold bg-neutral-800 text-yellow-400 cursor-pointer">Semua</button>
            <button onclick="pilihKategori('Makanan', this)" class="btn-kategori px-5 py-2 rounded-xl font-semibold bg-white cursor-pointer">Makanan</button>
            <button onclick="pilihKategori('Minuman', this)" class="btn-kategori px-5 py-2 rounded-xl font-semibold bg-white cursor-pointer">Minuman</button>
        </div>

        <div class="grid grid-cols-3 gap-4">
            @foreach ($menus as $menu)
                <div class="kartu-menu bg-white rounded-2xl shadow p-4"
                    data-nama="{{ $menu->nama_menu }}" data-kategori="{{ $menu->kategori }}">
                    <h3 class="font-bold">{{ $menu->nama_menu }}</h3>
                    <p class="text-xs text-neutral-500">{{ $menu->kategori }}</p>
                    <p class="text-xl font-bold my-3">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>

                    <button
                        onclick="tambahKeranjang({{ $menu->id }}, '{{ addslashes($menu->nama_menu) }}', {{ (float) $menu->harga }})"
                        @disabled($menu->status === 'habis')
                        class="w-full bg-yellow-400 py-2 rounded-xl text-sm font-bold cursor-pointer disabled:bg-neutral-200 disabled:text-neutral-400 disabled:cursor-not-allowed">
                        {{ $menu->status === 'habis' ? 'Habis' : '+ Tambah ke Keranjang' }}
                    </button>
                </div>
            @endforeach
        </div>
    </main>

    <form onsubmit="kirimPesanan(event)" class="w-80 bg-white p-6 flex flex-col shadow-lg">

        <h2 class="text-xl font-bold mb-4">Keranjang</h2>

        <label class="text-sm font-semibold mb-1">Nomor Meja</label>
        <select name="no_meja" id="no_meja" class="bg-neutral-100 px-3 py-2 rounded-xl text-sm mb-4 cursor-pointer">
            <option value="">Pilih meja....</option>
            @for ($i = 1; $i <= 10; $i++)
                <option value="{{ $i }}">Meja {{ $i }}</option>
            @endfor
        </select>

        <label class="text-sm font-semibold mb-1">Metode Pembayaran</label>
        <div class="flex gap-2 mb-4">
            <button type="button" data-metode="tunai" onclick="pilihMetode('tunai', this)" class="btn-metode flex-1 py-2 rounded-xl text-sm font-semibold bg-neutral-100 cursor-pointer">Tunai</button>
            <button type="button" data-metode="qris" onclick="pilihMetode('qris', this)" class="btn-metode flex-1 py-2 rounded-xl text-sm font-semibold bg-neutral-100 cursor-pointer">Qris</button>
        </div>

        <div id="keranjang-list" class="flex-1 overflow-y-auto border-t"></div>

        <div class="border-t pt-4 text-sm">
            <div class="flex justify-between"><span>Subtotal</span><span id="subtotal">Rp 0</span></div>
            <div class="flex justify-between"><span>Biaya layanan (5%)</span><span id="service">Rp 0</span></div>
            <div class="flex justify-between"><span>Pajak PB1 (10%)</span><span id="pajak">Rp 0</span></div>

            <div class="flex justify-between mt-3 text-lg font-bold">
                <span>Total Akhir</span><span id="total">Rp 0</span>
            </div>

            <button id="btn-submit" type="submit" class="w-full mt-4 bg-yellow-400 py-3 rounded-xl font-bold cursor-pointer disabled:bg-neutral-200 disabled:text-neutral-400 disabled:cursor-not-allowed">
                Buat Pesanan & Bayar
            </button>
        </div>
    </form>

    <script>
        let keranjang = []
        let metodeBayar = ''
        let kategoriAktif = 'semua'

        function tambahKeranjang(id, nama, harga) {
            let item = keranjang.find(i => i.id === id)

            if (item) {
                item.jumlah++
            } else {
                keranjang.push({ id: id, nama: nama, harga: harga, jumlah: 1 })
            }

            renderKeranjang()
        }

        function tambah(id) {
            keranjang.find(i => i.id === id).jumlah++
            renderKeranjang()
        }

        function kurang(id) {
            let item = keranjang.find(i => i.id === id)
            item.jumlah--

            if (item.jumlah <= 0) {
                keranjang = keranjang.filter(i => i.id !== id)
            }

            renderKeranjang()
        }

        function hapus(id) {
            keranjang = keranjang.filter(i => i.id !== id)
            renderKeranjang()
        }

        function renderKeranjang() {
            let list = document.getElementById('keranjang-list')
            let subtotal = 0

            list.innerHTML = ''

            if (keranjang.length === 0) {
                list.innerHTML = '<p class="text-sm text-neutral-400 py-4">Keranjang masih kosong</p>'
            }

            keranjang.forEach(item => {
                subtotal += item.harga * item.jumlah

                list.innerHTML += `
                    <div class="py-3 border-b flex justify-between">
                        <div>
                            <p class="font-bold">${item.nama}</p>
                            <p class="text-sm text-neutral-500">Rp ${item.harga.toLocaleString('id-ID')}</p>

                            <div class="flex items-center gap-3 mt-2">
                                <button type="button" onclick="kurang(${item.id})" class="w-7 h-7 rounded-lg bg-neutral-100 cursor-pointer">-</button>
                                <span class="text-sm">${item.jumlah}</span>
                                <button type="button" onclick="tambah(${item.id})" class="w-7 h-7 rounded-lg bg-neutral-100 cursor-pointer">+</button>
                            </div>
                        </div>

                        <div class="flex flex-col items-end justify-between">
                            <span class="font-bold text-sm">Rp ${(item.harga * item.jumlah).toLocaleString('id-ID')}</span>
                            <button type="button" onclick="hapus(${item.id})" class="bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded-lg cursor-pointer">Hapus</button>
                        </div>
                    </div>
                `
            })

            let service = Math.round(subtotal * 0.05)
            let pajak = Math.round((subtotal + service) * 0.10)

            document.getElementById('subtotal').innerHTML = 'Rp ' + subtotal.toLocaleString('id-ID')
            document.getElementById('service').innerHTML = 'Rp ' + service.toLocaleString('id-ID')
            document.getElementById('pajak').innerHTML = 'Rp ' + pajak.toLocaleString('id-ID')
            document.getElementById('total').innerHTML = 'Rp ' + (subtotal + service + pajak).toLocaleString('id-ID')
        }

        function pilihMetode(metode, tombol) {
            metodeBayar = metode

            document.querySelectorAll('.btn-metode').forEach(b => {
                b.classList.remove('bg-yellow-400')
                b.classList.add('bg-neutral-100')
            })

            tombol.classList.remove('bg-neutral-100')
            tombol.classList.add('bg-yellow-400')
        }

        function checkout() {
            if (keranjang.length === 0) {
                tampilNotif('Keranjang masih kosong', false)
                return false
            }

            if (document.getElementById('no_meja').value === '') {
                tampilNotif('Pilih nomor meja dulu', false)
                return false
            }

            if (metodeBayar === '') {
                tampilNotif('Pilih metode pembayaran dulu', false)
                return false
            }

            return true
        }

        function pilihKategori(kategori, tombol) {
            kategoriAktif = kategori

            document.querySelectorAll('.btn-kategori').forEach(b => {
                b.classList.remove('bg-neutral-800', 'text-yellow-400')
                b.classList.add('bg-white')
            })

            tombol.classList.remove('bg-white')
            tombol.classList.add('bg-neutral-800', 'text-yellow-400')

            filterMenu()
        }

        function filterMenu() {
            let kata = document.getElementById('cari').value.toLowerCase()

            document.querySelectorAll('.kartu-menu').forEach(kartu => {
                let cocokKategori = kategoriAktif === 'semua' || kartu.dataset.kategori === kategoriAktif
                let cocokNama = kartu.dataset.nama.toLowerCase().includes(kata)

                kartu.classList.toggle('hidden', !(cocokKategori && cocokNama))
            })
        }

        let timerNotif

        function tampilNotif(pesan, sukses) {
            let notif = document.getElementById('notif')

            notif.className = 'fixed top-6 right-6 z-50 max-w-sm px-5 py-3 rounded-xl shadow-lg text-white font-semibold '
                + (sukses ? 'bg-green-600' : 'bg-red-600')
            notif.innerText = pesan

            clearTimeout(timerNotif)
            timerNotif = setTimeout(() => notif.classList.add('hidden'), sukses ? 3000 : 5000)
        }

        async function kirimPesanan(event) {
            event.preventDefault()

            if (!checkout()) return

            let tombol = document.getElementById('btn-submit')
            tombol.disabled = true

            try {
                let response = await fetch('/kasir/pesanan', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        no_meja: document.getElementById('no_meja').value,
                        metode_bayar: metodeBayar,
                        items: keranjang.map(item => ({ menu_id: item.id, jumlah: item.jumlah }))
                    })
                })

                let data = await response.json()

                if (response.ok) {
                    tampilNotif(data.message, true)

                    keranjang = []
                    document.getElementById('no_meja').value = ''
                    metodeBayar = ''
                    document.querySelectorAll('.btn-metode').forEach(b => {
                        b.classList.remove('bg-yellow-400')
                        b.classList.add('bg-neutral-100')
                    })
                    renderKeranjang()
                } else if (data.errors) {
                    tampilNotif(Object.values(data.errors).flat().join(' '), false)
                } else {
                    tampilNotif(data.message || 'Terjadi kesalahan', false)
                }
            } catch (error) {
                tampilNotif('Gagal terhubung ke server', false)
            }

            tombol.disabled = false
        }

        renderKeranjang()
    </script>
</body>
</html>