<!DOCTYPE html>
<html lang="pt-BR" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SisGovernança' }}</title>

    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <style>
        html, body { height: 100%; margin: 0; }
        body { display: flex; flex-direction: column; min-height: 100vh; }
        .main-wrapper { flex: 1 0 auto; display: flex; align-items: stretch; }
        .sidebar-wrapper { width: 260px; background-color: #212529; }
        .content-area { flex: 1; padding: 1.5rem; background-color: #f8f9fa; }
    </style>
</head>
<body class="bg-light">

    <!-- Menu Horizontal Superior -->
    @include('partials.navbar')

    <div class="main-wrapper">
        <!-- Menu Vertical Esquerda -->
        @include('partials.sidebar')

        <!-- Conteúdo Principal -->
        <main class="content-area">
            @yield('content')
        </main>
    </div>

    <!-- Rodapé -->
    @include('partials.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- OBRIGATÓRIO NO LARAVEL: Injeta os scripts enviados pelo @push('scripts') das views -->
    @stack('scripts')
</body>
</html>