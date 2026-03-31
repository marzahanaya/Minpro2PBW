<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Portofolio Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Portofolio</a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#experience">Experience</a></li>
                <li class="nav-item"><a class="nav-link" href="#certificates">Certificates</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- HOME -->
<section id="home" class="text-center p-5">
    <div class="container">
        <?php
        $profil = mysqli_query($conn, "SELECT * FROM profil LIMIT 1");
        $data = mysqli_fetch_assoc($profil);
        ?>
        <img src="<?= $data['foto']; ?>" width="150">
        <h1><?= $data['nama']; ?></h1>
        <p><?= $data['deskripsi']; ?></p>
    </div>
</section>

<!-- ABOUT -->
<section id="about" class="py-5">
    <div class="container">
        <h2 class="text-center mb-4">About Me</h2>

        <p class="text-center">
            Saya adalah Mahasiswi Prodi Sistem Informasi Universitas Mulawarman yang memiliki minat dalam pengembangan website dan terus belajar teknologi baru.
        </p>

        <h4 class="mt-4">Skills</h4>

        <?php
        $skills = mysqli_query($conn, "SELECT * FROM skills");
        while ($s = mysqli_fetch_assoc($skills)) {
        ?>
            <label><?= $s['nama']; ?></label>
            <div class="progress mb-3">
                <div class="progress-bar" style="width: <?= $s['level']; ?>%"></div>
            </div>
        <?php } ?>

    </div>
</section>

<!-- EXPERIENCE -->
<section id="experience" class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-4">Experience</h2>

        <div class="list-group">
            <?php
            $exp = mysqli_query($conn, "SELECT * FROM experience");
            while ($e = mysqli_fetch_assoc($exp)) {
            ?>
                <div class="list-group-item">
                    <?= $e['deskripsi']; ?>
                </div>
            <?php } ?>
        </div>

    </div>
</section>

<!-- CERTIFICATES -->
<section id="certificates" class="py-5">
    <div class="container">
        <h2 class="text-center mb-4">Certificates</h2>

        <div class="row">
            <?php
            $cert = mysqli_query($conn, "SELECT * FROM certificates");
            while ($c = mysqli_fetch_assoc($cert)) {
            ?>
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <img src="<?= $c['gambar']; ?>" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title"><?= $c['judul']; ?></h5>
                            <p class="card-text"><?= $c['deskripsi']; ?></p>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

    </div>
</section>

</body>
</html>