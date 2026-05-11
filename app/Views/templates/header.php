<!DOCTYPE html>
<html lang="es" class="h-100" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CodeIgniter - IoT</title>
    <link rel="stylesheet" href="<?= base_url('assets/app.css') ?>">

<!-- Grid.js -->
    <link
      href="https://unpkg.com/gridjs/dist/theme/mermaid.min.css"
      rel="stylesheet"
    />

    <script src="https://unpkg.com/gridjs/dist/gridjs.umd.js"></script>

    <script type="module" src="<?= base_url('assets/app.js') ?>"></script>
</head>


<body class="d-flex flex-column h-100">
    <header>
        <nav class="navbar bg-dark navbar-expand-md" data-bs-theme="dark">
            <div class="container">
                <a class="navbar-brand" href="#">IoT</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a class="nav-link" href="#">Elemento</a></li>
                        <li class="nav-item dropdown">
                            <button class="nav-link dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Lista
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Elemento 1</a></li>
                                <li><a class="dropdown-item" href="#">Elemento 2</a></li>
                                <li><a class="dropdown-item" href="#">Elemento 3</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="flex-shrink-0">
        <div class="container my-3">