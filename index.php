<?php
include("conn.php");

$query = "SELECT * FROM sertifikat";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Portfolio Website</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <nav class="navbar">
        <h2 class="logo">Website liya ^-^ </h2>
        <div class="menu">
            <a href="#Beranda">Beranda</a>
            <a href="#Skill">Skills</a>
            <a href="#Pengalaman">Pengalaman</a>
            <a href="#Sertifikat">Sertifikat</a>
        </div>
    </nav>

    <section id="Beranda" class="hero">
        <div class="hero-content">
            <h1>Halo, Saya Nur Aliyya</h1>
            <h2 class="tagline">Information Systems Student</h2>

            <p>
                Perkenalkan Saya adalah mahasiswa Sistem Informasi angkatan 2024 yang memiliki minat dalam
                bidang teknologi, pengembangan aplikasi. Saya senang mempelajari hal-hal baru.
            </p>

            <p>
                Di luar aktivitas perkuliahan, saya senang menonton film, dan mendengarkan musik, 
                serta memiliki hobi memasak dan mencoba berbagai resep baru.
            </p>

            <img src="foto.jpeg" alt="Foto Nur Aliyya" class="profile">
        </div>
    </section>

    <section id="Skill" class="skill">
        <h2>Skills</h2>

        <div class="skill">
            <div class="skill-info">
                <span>HTML / CSS</span>
                <span>60%</span>
            </div>
            <div class="progress">
                <div class="progress-bar" style="width:60%"></div>
            </div>
        </div>

        <div class="skill">
            <div class="skill-info">
                <span>Database / SQL</span>
                <span>75%</span>
            </div>
            <div class="progress">
                <div class="progress-bar" style="width:75%"></div>
            </div>
        </div>

        <div class="skill">
            <div class="skill-info">
                <span>Cooking</span>
                <span>89%</span>
            </div>
            <div class="progress">
                <div class="progress-bar" style="width:89%"></div>
            </div>
        </div>
    </section>

    <section id="Pengalaman" class="Pengalaman">
        <h2>Pengalaman</h2>

        <div class="exp-card">
            <img src="aplikasi.jpeg" alt="">
            <div class="exp-content">
                <h3>Koordinator Kesehatan & Konsumsi – APLIKASI</h3>
                <p class="year">Human Resource Development | 2025</p>
                <p>Salah satu program kerja besar di himpunan Sistem Informasi yaitu APLIKASI. Saya bertanggung jawab mengelola konsumsi dan memastikan kesehatan seluruh peserta serta panitia selama kegiatan berlangsung.</p>
            </div>
        </div>

        <div class="exp-card">
            <img src="upgrading.jpeg" alt="">
            <div class="exp-content">
                <h3>Panitia divisi Perlengkapan & Konsumsi – UPGRADING</h3>
                <p class="year">Human Resource Development | 2025</p>
                <p>Membantu untuk meningkatkan kualitas anggota melalui teamwork dan pengembangan diri.</p>
            </div>
        </div>

        <div class="exp-card">
            <img src="relacs.jpeg" alt="">
            <div class="exp-content">
                <h3> Sosialisasi –  Goes to School</h3>
                <p class="year">Relations & Community Services | 2025</p>
                <p>Memperkenalkan Prodi Sistem Informasi kepada sekolah SMA/SMK yaitu salah satu program kerja relacs(Relations & Community Services).</p>
            </div>
        </div>

        <div class="exp-card">
            <img src="dbl.png" alt="">
            <div class="exp-content">
                <h3>Panitia DBL Samarinda</h3>
                <p class="year">Kalimantan Timur | 2026</p>
                <p>Terlibat dalam kepanitiaan kompetisi basket tingkat pelajar sebagai bagian pembinaan menuju tingkat nasional.</p>
            </div>
        </div>
    </section>

    <div class="cert-container">

<?php
include 'conn.php';

$query = "SELECT * FROM sertifikat";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {

    // mapping gambar berdasarkan judul
    if ($row['judul'] == 'Koordinator Kesehatan & Konsumsi') {
        $gambar = 'keskom.jpeg';
    } elseif ($row['judul'] == 'Kepanitiaan Information System Association') {
        $gambar = 'departemen.jpeg';
    } elseif ($row['judul'] == 'Kuliah Umum') {
        $gambar = 'umum.jpeg';
    } elseif ($row['judul'] == 'Peserta Aplikasi') {
        $gambar = 'pesertaapk.jpeg';
    } elseif ($row['judul'] == 'Mengikuti Ospek Gear') {
        $gambar = 'gear.jpeg';
    } else {
        $gambar = 'default.jpeg'; // kalau ga ketemu
    }
?>

    <div class="cert-card">
        <img src="assets/<?php echo $gambar; ?>" alt="">
        <h3><?php echo $row['judul']; ?></h3>
        <p>Tahun <?php echo $row['tahun']; ?></p>
    </div>

<?php } ?>

</div>

    <footer>
        <p>© 2025 Nur Aliyya | Portfolio Website</p>
    </footer>

</body>
</html>