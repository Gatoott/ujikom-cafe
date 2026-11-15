@if (session('success'))
    <script>
        tampilNotif(@json(session('success')), true)
    </script>
@endif

@if (session('error'))
    <script>
        tampilNotif(@json(session('error')), false)
    </script>
@endif