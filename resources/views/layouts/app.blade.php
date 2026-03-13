<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GOR Badminton Adam Malik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <style>
        .navbar-brand { font-weight: bold; color: #1B5E20 !important; }
        .badge-available { background-color: #2E7D32; }
        .badge-maintenance { background-color: #E65100; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
        <div class="container">
            <a class="navbar-brand" href="/">🏸 GOR Badminton Adam Malik</a>
            <div class="navbar-nav">
                <a class="nav-link" href="/courts">Lapangan</a>
                <a class="nav-link" href="/bookings">Booking</a>
                <a class="nav-link" href="/pricings">Harga Sewa</a>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
    </script>
</body>
</html>
