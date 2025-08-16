<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SI Hewan Masuk-Keluar</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        body, html {
    height: 100%;
    margin: 0;
    background-image: url('{{ asset('image/hijau.png') }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
}

        .navbar-custom {
            background-color: rgba(157, 192, 143, 0.76);
        }

        .content-wrapper {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            margin-top: 30px;
        }
         /* Hover warna putih pada navbar link & button logout */
    .navbar-custom a.text-dark:hover,
    .navbar-custom button.text-dark:hover {
        color: white !important;
        cursor: pointer;
    }
    </style>
</head>
<body>
<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom px-4 py-3 shadow-sm">
    <div class="container-fluid d-flex justify-content-between align-items-center">

        <!-- Navigasi -->
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('dashboard') }}" class="text-dark text-decoration-none fw-bold">
                <i class="fas fa-home"></i>
            </a>
            <a href="{{ route('animals.index') }}" class="text-dark text-decoration-none">Hewan</a>
            <span class="text-dark">|</span>
            <a href="{{ route('animal_entries.index') }}" class="text-dark text-decoration-none">Masuk</a>
            <span class="text-dark">|</span>
            <a href="{{ route('animal_exits.index') }}" class="text-dark text-decoration-none">Keluar</a>
        </div>

       <!-- Ganti Akun & Logout -->
<div class="d-flex align-items-center gap-3">
    <!-- Icon Profile -->
    <a href="{{ route('profile.edit') }}" class="text-dark text-decoration-none d-flex align-items-center">
        <i class="fas fa-user-circle me-1"></i>
    </a>

    <!-- Icon Riwayat -->
<a href="{{ route('riwayat.index') }}" title="Riwayat" class="text-dark text-decoration-none d-flex align-items-center hover-white-icon">
    <i class="fas fa-history fa-lg me-1"></i>
</a>
    <!-- Logout -->
    <form method="POST" action="{{ route('logout') }}" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-link text-dark text-decoration-none d-flex align-items-center p-0 m-0" style="border: none;">
            <i class="fas fa-sign-out-alt me-1"></i>
        </button>
    </form>
</div>

    </div>
</nav>




        <div class="container content-wrapper">
            @yield('content')
        </div>
    </div>
    @stack('scripts')

    <!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery (wajib untuk Select2) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Inisialisasi Select2 -->
<script>
    $(document).ready(function() {
        $('.select2').select2(); 
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('login_success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Login Berhasil',
        text: '{{ session('login_success') }}',
        showConfirmButton: false,
        timer: 2000
    });
</script>
@endif


</body>
</html>
