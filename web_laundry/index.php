<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
            <div class="container">

                <a class="navbar-brand" href="index.php?page=home">Laundry saya</a>

                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="index.php?page=home">Home</a>
                    <a class="nav-link" href="index.php?page=tentang">Tentang</a>
                    <a class="nav-link" href="index.php?page=kontak">Kontak</a>
                </div>

            </div>
        </nav>
    </header>

    <main class="flex-grow-1">

        <?php

        // 1. Cek apakah variabel GET['page'] sudah ada
        $page = isset($_GET['page']) ? $_GET['page'] : 'home';

        // 2. Membuat daftar halaman
        $halaman_allowed = array('home','tentang','kontak','create','show','edit','delete');

        // 3. Include halaman yang sesuai
        if (in_array($page, $halaman_allowed) && file_exists("pages/$page.php")) {
            include("pages/$page.php");
        } else {
            include("pages/404.php");
        }

        ?>

    </main>

    <footer class="bg-secondary text-white text-center p-3">
        <p class="mb-0">Sistem Informasi Laundry &copy; 2026</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
