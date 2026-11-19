<div id="modal-password" class="hidden fixed inset-0 z-50 items-center justify-center bg-black/50 backdrop-blur-sm p-4" onclick="if (event.target === this) tutupModalPassword()">

    <div class="w-full max-w-md rounded-2xl bg-white p-6 text-black shadow-2xl">

        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-xl font-bold">Ganti Kata Sandi</h2>
            </div>

            <button type="button" onclick="tutupModalPassword()" class="rounded-lg p-1.5 text-neutral-400 hover:bg-neutral-100 hover:text-black cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="form-password" action="{{ route('kasir.ganti-pw') }}" method="post" class="mt-5 space-y-4">
            @csrf

            <div>
                <label class="mb-1 block text-sm font-semibold">Password Saat Ini</label>
                <input type="password" name="password_lama" class="w-full rounded-lg bg-neutral-100 px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold">Password Baru</label>
                <input type="password" name="password_baru" placeholder="Masukkan password baru..." class="w-full rounded-lg bg-neutral-100 px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold">Konfirmasi Password Baru</label>
                <input type="password" name="password_baru_confirmation" placeholder="Ulangi password baru..." class="w-full rounded-lg bg-neutral-100 px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-yellow-400">
            </div>

            @if ($errors->gantiPassword->any())
                <p class="rounded-lg bg-red-50 px-3 py-2 text-sm text-red-600">
                    {{ $errors->gantiPassword->first() }}
                </p>
            @endif

            <div class="grid grid-cols-2 gap-3 pt-2">
                <button type="button" onclick="tutupModalPassword()" class="rounded-lg bg-neutral-100 py-3 text-sm font-bold hover:bg-neutral-200 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="rounded-lg bg-yellow-400 py-3 text-sm font-bold hover:bg-yellow-500 cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const modalPassword = document.getElementById('modal-password');

    function bukaModalPassword() {
        modalPassword.classList.remove('hidden');
        modalPassword.classList.add('flex');
    }

    function tutupModalPassword() {
        modalPassword.classList.add('hidden');
        modalPassword.classList.remove('flex');
        document.getElementById('form-password').reset();
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') tutupModalPassword();
    });

    @if ($errors->gantiPassword->any())
        bukaModalPassword();
    @endif
</script>