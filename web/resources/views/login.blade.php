<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-putih-dikit flex justify-center ">
        <div class="bg-white w-1/4 rounded-lg mt-32">
            <div class="bg-second py-5 text-white text-center rounded-t">
                <h1 class="text-2xl text-primary font-bold">Kedai Kopi Senja</h1>
                <p>Masuk Sebagai Kasir</p>
            </div>
            
            <form method="post" action="{{ route('kasir.login') }}" class="p-7 flex flex-col gap-3">
                @csrf
                <div class="flex flex-col gap-2">
                    <label>Username</label>
                    <input name="username" type="text" placeholder="Username" class="border p-2 rounded">
                </div>

                <div class="flex flex-col gap-2">
                    <label>Password</label>
                    <input name="password" type="password" placeholder="Password" class="border p-2 rounded">
                </div>

                <button type="submit" class="bg-primary p-2 w-full rounded-lg mt-3 font-bold cursor-pointer">Login</button>
            </form>
        </div>
</body>
</html>