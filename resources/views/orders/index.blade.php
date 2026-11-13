<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir</title>

    <script type="text/javascript"
		src="https://app.stg.midtrans.com/snap/snap.js"
    data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script></body>
</head>
<body>
    <form action="{{ route('orders.store') }}" method="post">
        @csrf

        <label for="">nama</label><br>
        <input type="text" name="nama_pelanggan">

        <label for="">total</label><br>
        <input type="number" name="total">

        <button>Buat Pesanan</button>
    </form>
    
</body>
</html>