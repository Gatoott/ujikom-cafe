<aside class="w-64 bg-neutral-800 text-white p-4 flex flex-col h-screen">
    <div class="mb-8 px-2">
        <h1 class="text-2xl font-bold text-yellow-400">Kedai Kopi Senja</h1>
        <p class="text-sm">Kasir</p>
    </div>

    <nav class="flex flex-col gap-2 font-semibold">
        <a href="/kasir" class="{{ request()->is('kasir') ? 'bg-yellow-400 text-black rounded-xl' : '' }} px-4 py-3">Pemesanan Menu</a>
        <a href="/pesanan" class="{{ request()->is('pesanan') ? 'bg-yellow-400 text-black rounded-xl' : '' }} px-4 py-3">Antrian Pesanan</a>
        <a href="/reset-password" class="{{ request()->is('reset-password') ? 'bg-yellow-400 text-black rounded-xl' : '' }} px-4 py-3">Reset Password</a>
    </nav>

    <div class="mt-auto flex flex-col gap-3 w-full">
        <button type="button" onclick="bukaModalPassword()" class="w-full bg-neutral-600 py-3 rounded-xl text-sm font-semibold cursor-pointer">Ganti Password</button>

        <form action="/logout" method="post" class="w-full" onsubmit="return konfirmasi(event, 'Yakin ingin logout?', 'Kamu akan kelaur dari akun ini', 'warning')">
            @csrf
            <button type="submit" class="w-full bg-red-600 py-3 rounded-xl text-sm font-semibold cursor-pointer">Logout</button>
        </form>
    </div>
</aside>
 
<x-ganti-password/>

