<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SIMDO') - Sistem Manajemen Dokumen</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-body-secondary">
    <div class="d-flex align-items-center justify-content-center vh-100">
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
</body>
</html>
