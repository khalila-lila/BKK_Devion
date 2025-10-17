<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - BKK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    {{-- Pesan Selamat Datang --}}
    <div class="alert alert-success d-flex justify-content-between align-items-center">
        <div>
            Selamat datang, <strong>{{ auth()->user()->name }}</strong>!
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">Logout</button>
        </form>
    </div>

    {{-- Card Data User --}}
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Data Akun BKK</h5>
        </div>
        <div class="card-body">
            <ul class="list-group">
                <li class="list-group-item"><b>Nama Perusahaan:</b> {{ auth()->user()->name }}</li>
                <li class="list-group-item"><b>Bidang Usaha:</b> {{ auth()->user()->bidang_usaha }}</li>
                <li class="list-group-item"><b>Alamat:</b> {{ auth()->user()->alamat }}</li>
                <li class="list-group-item"><b>Telepon:</b> {{ auth()->user()->telepon }}</li>
                <li class="list-group-item"><b>Email:</b> {{ auth()->user()->email }}</li>
                <li class="list-group-item"><b>Role:</b> {{ auth()->user()->role }}</li>
            </ul>
        </div>
    </div>

</div>

</body>
</html>
