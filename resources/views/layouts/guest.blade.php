<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SIMDO') - Sistem Manajemen Dokumen</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/interactions.css') }}">
    <style>
        body.guest-bg {
            background-color: #eef2f7;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cg fill='none' stroke='%230d6efd' stroke-width='1.5' opacity='0.08'%3E%3Crect x='16' y='20' width='40' height='52' rx='3'/%3E%3Cpath d='M42 20 L56 34 L42 34 Z' fill='%230d6efd' stroke='none'/%3E%3Cline x1='23' y1='40' x2='49' y2='40'/%3E%3Cline x1='23' y1='49' x2='49' y2='49'/%3E%3Cline x1='23' y1='58' x2='40' y2='58'/%3E%3Crect x='84' y='84' width='40' height='52' rx='3'/%3E%3Cpath d='M110 84 L124 98 L110 98 Z' fill='%230d6efd' stroke='none'/%3E%3Cline x1='91' y1='104' x2='117' y2='104'/%3E%3Cline x1='91' y1='113' x2='117' y2='113'/%3E%3Cline x1='91' y1='122' x2='108' y2='122'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 160px 160px;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        .guest-floating-icon {
            position: fixed;
            color: #0d6efd;
            opacity: .07;
            z-index: 0;
            animation: guest-float 9s ease-in-out infinite;
        }
        .guest-floating-icon:nth-child(2) { animation-delay: -3s; }
        .guest-floating-icon:nth-child(3) { animation-delay: -6s; }

        @keyframes guest-float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-22px) rotate(4deg); }
        }

        @media (prefers-reduced-motion: reduce) {
            .guest-floating-icon { animation: none; }
        }

        .guest-card-wrapper { position: relative; z-index: 1; }
    </style>
</head>
<body class="bg-body-secondary guest-bg">
    <i class="bi bi-file-earmark-text guest-floating-icon" style="top: 8%; left: 8%; font-size: 5rem;"></i>
    <i class="bi bi-folder2-open guest-floating-icon" style="bottom: 10%; left: 12%; font-size: 4rem;"></i>
    <i class="bi bi-file-earmark-check guest-floating-icon" style="top: 12%; right: 10%; font-size: 4.5rem;"></i>
    <i class="bi bi-clipboard-check guest-floating-icon" style="bottom: 8%; right: 8%; font-size: 4rem;"></i>

    <div class="d-flex align-items-center justify-content-center vh-100 guest-card-wrapper">
        <div class="w-100" style="max-width: 420px;">
            <div class="text-center mb-4">
                <i class="bi bi-file-earmark-richtext display-4 text-primary"></i>
                <h1 class="h4 mt-2 mb-0">SIMDO</h1>
                <p class="text-muted small">Sistem Manajemen Dokumen</p>
            </div>
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <div id="page-loading-bar"></div>
    <div id="page-loading-overlay">
        <div class="doc-loader">
            <span class="doc"></span>
            <span class="doc"></span>
            <span class="doc"></span>
        </div>
        <div class="mt-3 text-muted small">Memuat...</div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/interactions.js') }}"></script>
</body>
</html>
