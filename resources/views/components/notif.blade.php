@if (session('success'))
    <script>
        window.addEventListener('DOMContentLoaded', function () {
            tampilNotif(@json(session('success')), true);
        });
    </script>
@endif

@if (session('error'))
    <script>
        window.addEventListener('DOMContentLoaded', function () {
            tampilNotif(@json(session('error')), false);
        });
    </script>
@endif