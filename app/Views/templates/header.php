<!DOCTYPE html>
<html lang="es" class="h-100" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estación Climática DHT11</title>
    
    <link rel="stylesheet" href="<?= base_url('assets/app.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <!-- tsParticles -->
    <script src="https://cdn.jsdelivr.net/npm/@tsparticles/preset-fire@3/tsparticles.preset.fire.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tsparticles/preset-snow@3/tsparticles.preset.snow.min.js"></script>

    <!-- Grid.js -->
    <link href="https://unpkg.com/gridjs/dist/theme/mermaid.min.css" rel="stylesheet" />
    <script src="https://unpkg.com/gridjs/dist/gridjs.umd.js"></script>

    <script type="module" src="<?= base_url('assets/app.js') ?>"></script>
</head>

<body class="d-flex flex-column h-100" id="body">

    <!-- Fondo de partículas -->
    <div id="tsparticles" style="position: fixed; inset: 0; z-index: -1; pointer-events: none;"></div>

    <header>
        <nav class="navbar shadow-lg" id="main-navbar" style="background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(10px);">
            <div class="container-fluid px-4 py-3">

                <!-- Título / Logo (solo texto, no es botón) -->
                <div class="d-flex align-items-center gap-3">
                    <i class="fas fa-temperature-high fa-3x text-warning"></i>
                    <div>
                        <h4 class="mb-0 fw-bold text-white">ESTACIÓN CLIMÁTICA</h4>
                        <small class="text-light opacity-75">DHT11 • Internet of Things</small>
                    </div>
                </div>
                </div>

            </div>
        </nav>
    </header>

    <main class="flex-shrink-0">
        <div class="container my-4">