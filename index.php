<?php include "config/db.php"; ?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Direktori Pelajar Online</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script defer src="assets/js/script.js"></script>
</head>
<body>
<header class="site-header" id="home">
    <nav class="navbar">
        <a href="#home" class="brand" aria-label="Sistem Direktori Pelajar Online">
            <div class="logo">DP</div>
            <span>Direktori Pelajar</span>
        </a>

        <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">☰</button>

        <ul class="nav-links" id="navLinks">
            <li><a href="#home">Home</a></li>
            <li><a href="#tentang">Tentang Sistem</a></li>
            <li><a href="#daftar">Daftar Pelajar</a></li>
            <li><a href="#senarai">Senarai Pelajar</a></li>
            <li><a href="#hubungi">Hubungi Kami</a></li>
        </ul>
    </nav>

    <section class="hero section-padding">
        <div class="hero-content">
            <p class="tagline">Aplikasi Web Responsif • IPA 4072</p>
            <h1>Sistem Direktori Pelajar Online</h1>
            <p>
                Platform ringkas dan moden untuk mendaftar, menyimpan dan memaparkan
                maklumat pelajar secara tersusun melalui pangkalan data.
            </p>
            <div class="hero-actions">
                <a href="#daftar" class="btn primary">Daftar Pelajar</a>
                <a href="#senarai" class="btn secondary">Lihat Senarai</a>
            </div>
        </div>
        <div class="hero-card">
            <div class="circle-icon">🎓</div>
            <h3>Direktori Digital</h3>
            <p>Data pelajar disimpan ke pangkalan data dan dipaparkan dalam bentuk kad.</p>
            <div class="status-row"><span></span> Database Connected</div>
        </div>
    </section>
</header>

<main>
    <section class="section-padding about" id="tentang">
        <div class="section-title">
            <p>Tentang Sistem</p>
            <h2>Tujuan, Objektif, Visi dan Misi</h2>
        </div>
        <div class="info-grid">
            <article class="info-card">
                <h3>Tujuan</h3>
                <p>Membangunkan aplikasi web direktori pelajar yang memudahkan proses pendaftaran dan semakan maklumat pelajar secara online.</p>
            </article>
            <article class="info-card">
                <h3>Objektif</h3>
                <p>Menyediakan borang pendaftaran, menyimpan data ke pangkalan data dan memaparkan senarai pelajar dengan susun atur yang kemas.</p>
            </article>
            <article class="info-card">
                <h3>Visi</h3>
                <p>Menjadi sistem pengurusan maklumat pelajar yang mudah digunakan, pantas dan sesuai untuk pelbagai peranti.</p>
            </article>
            <article class="info-card">
                <h3>Misi</h3>
                <p>Membantu pengguna mengurus data pelajar dengan lebih sistematik, selamat dan responsif.</p>
            </article>
        </div>
    </section>

    <section class="section-padding form-section" id="daftar">
        <div class="form-wrapper">
            <div class="form-text">
                <p class="tagline">Daftar Pelajar</p>
                <h2>Borang Pendaftaran Pelajar</h2>
                <p>Isi semua maklumat yang diperlukan. Medan nama, email dan program menggunakan atribut <b>required</b>.</p>
            </div>

            <form class="student-form" action="pages/simpan.php" method="POST" id="studentForm">
                <label for="nama">Nama Pelajar</label>
                <input type="text" id="nama" name="nama" placeholder="Contoh: Ahmad Hakimi" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="contoh@email.com" required>

                <label for="program">Program</label>
                <select id="program" name="program" required>
                    <option value="">-- Pilih Program --</option>
                    <option>Diploma Teknologi Pembangunan Aplikasi Web&Mobile</option>
                    <option>Diploma Teknologi Komputer Rangkaian</option>
                    <option>Diploma Teknologi Multimedia Interaktif</option>
                    <option>Diploma Cadd Senibina</option>
                </select>

                <button type="submit" class="btn primary full">Simpan Data</button>
            </form>
        </div>
    </section>

    <section class="section-padding students" id="senarai">
        <div class="section-title">
            <p>Senarai Pelajar</p>
            <h2>Data Pelajar Berdaftar</h2>
        </div>
        <div class="student-grid">
            <?php
            $sql = "SELECT * FROM pelajar ORDER BY id DESC";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '
                    <article class="student-card">
                        <div class="avatar">'. strtoupper(substr(htmlspecialchars($row["nama"]), 0, 1)) .'</div>
                        <div>
                            <h3>'. htmlspecialchars($row["nama"]) .'</h3>
                            <p>'. htmlspecialchars($row["email"]) .'</p>
                            <span>'. htmlspecialchars($row["program"]) .'</span>
                        </div>
                    </article>';
                }
            } else {
                echo '<p class="empty">Tiada data pelajar buat masa ini.</p>';
            }
            ?>
        </div>
    </section>

    <section class="section-padding contact" id="hubungi">
        <div class="section-title">
            <p>Hubungi Kami</p>
            <h2>Maklumat Perhubungan</h2>
        </div>
        <div class="contact-grid">
            <div class="contact-card"><b>Alamat</b><p>ADTEC JTM Kampus Kuala Langat, Selangor</p></div>
            <div class="contact-card"><b>No. Telefon</b><p>03-1234 5678</p></div>
            <div class="contact-card"><b>Email</b><p>direktori@adtec.edu.my</p></div>
            <div class="contact-card"><b>Media Sosial</b><p>Facebook / Instagram: @DirektoriPelajar</p></div>
            <div class="contact-card"><b>Waktu Operasi</b><p>Isnin - Jumaat, 8.00 pagi - 5.00 petang</p></div>
        </div>
    </section>
</main>

<footer>
    <p>© 2026 Sistem Direktori Pelajar Online. Dibangunkan untuk IPA 4072.</p>
</footer>
</body>
</html>
