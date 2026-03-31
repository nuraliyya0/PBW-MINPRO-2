# Mini Project Portofolio Website
## Nama: Nur Aliyya 
## Nim: 2409116094
## Kelas: Sistem Informasi-C
# Deskripsi
Project ini merupakan website portfolio pribadi yang dibuat menggunakan HTML dan CSS. Website ini bertujuan untuk menampilkan profil diri, kemampuan (skills), pengalaman organisasi, serta sertifikat yang telah diperoleh. Website ini dirancang dengan tampilan sederhana, modern, dan bernuansa pink sesuai dengan preferensi desain pribadi.
# Teknologi yang digunakan
## - HTML
HTML digunakan untuk membangun struktur utama website seperti navbar, beranda, skills, pengalaman, dan sertifikat. 
## - CSS
CSS digunakan untuk mengatur tampilan visual seperti warna, layout, font, serta membuat progress bar dan card agar terlihat rapi dan modern. Seluruh desain dibuat secara manual untuk melatih pemahaman dasar front-end development.
# Struktur setiap tampilan section
## Navbar
Navbar berfungsi sebagai navigasi utama yang menghubungkan setiap section dalam satu halaman menggunakan anchor link.
<img width="1788" height="112" alt="image" src="https://github.com/user-attachments/assets/47cc2538-b604-4004-a034-20be99e12ba0" />

## Section Beranda
Merupakan bagian pembuka yang menampilkan nama lengkap, tagline, deskripsi singkat, serta foto profil. Bagian ini menjadi identitas utama dan kesan pertama dari website portfolio.
<img width="1874" height="869" alt="image" src="https://github.com/user-attachments/assets/6a49d9c5-633a-4fb2-bd90-07c9de58939c" />

## Section Skills
Menampilkan daftar kemampuan dalam bentuk progress bar dengan persentase tertentu. Progress bar dibuat menggunakan elemen div dan pengaturan width pada CSS, sehingga menampilkan visualisasi tingkat penguasaan setiap kemampuan.
<img width="1767" height="437" alt="image" src="https://github.com/user-attachments/assets/b5d8a081-f341-4051-b395-c3ebb689d229" />

## Section Pengalaman
Berisi daftar pengalaman organisasi dan kepanitiaan yang ditampilkan dalam bentuk card. Setiap card memuat gambar kegiatan, nama kegiatan, tahun, serta deskripsi singkat peran yang dijalankan.
<img width="1840" height="860" alt="image" src="https://github.com/user-attachments/assets/e3857c51-23a4-4dc7-ae9c-53e4c383744d" />
<img width="1829" height="849" alt="image" src="https://github.com/user-attachments/assets/8de2fa01-317d-412a-883a-d7c80aeffc49" />
<img width="1852" height="855" alt="image" src="https://github.com/user-attachments/assets/ada42c58-f2fd-4b4c-9d68-7001f6254b32" />

## Section Sertifikat
Menampilkan beberapa sertifikat dalam bentuk card yang berisi gambar, judul, dan tahun. Bagian ini berfungsi untuk menunjukkan pencapaian dan partisipasi dalam kegiatan akademik maupun organisasi.
<img width="1831" height="831" alt="image" src="https://github.com/user-attachments/assets/e052d3f9-cd1e-4d13-af38-889f7e1ed78d" />

## Footer 
Penjelasan paling bawah, Di isi dengan nama dan penjelasan singkat

# Struktur Folder
<img width="243" height="362" alt="image" src="https://github.com/user-attachments/assets/3ae49b2b-5a64-49cc-af86-1a30fb8b2a52" />

# Penjelasan Code
1. conn.php
<img width="756" height="366" alt="image" src="https://github.com/user-attachments/assets/1a2d2419-8518-49ad-ab9f-36928a87a379" />
Variabel $host, $user, $pass, dan $dbname berisi informasi konfigurasi database, yaitu alamat server, username, password, dan nama database yang digunakan. Koneksi dibuat menggunakan fungsi mysqli_connect() dan disimpan dalam variabel $conn.

Selanjutnya, dilakukan pengecekan apakah koneksi berhasil atau tidak. Jika gagal, program akan dihentikan dan menampilkan pesan kesalahan menggunakan mysqli_connect_error(). Terakhir, fungsi mysqli_set_charset() digunakan untuk mengatur karakter encoding menjadi utf8mb4 agar mendukung berbagai jenis karakter, termasuk simbol dan emoji. Secara keseluruhan, kode ini berfungsi sebagai konfigurasi dasar untuk menghubungkan aplikasi dengan database secara aman dan stabil.

2. index.php
```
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
while ($row = mysqli_fetch_assoc($result)) {

    $map = [
        'Koordinator Kesehatan & Konsumsi' => 'keskom.jpeg',
        'Kepanitiaan Information System Association' => 'departemen.jpeg',
        'Kuliah Umum' => 'umum.jpeg',
        'Peserta Aplikasi' => 'pesertaapk.jpeg',
        'Mengikuti Ospek Gear' => 'gear.jpeg'
    ];

    $gambar = isset($map[$row['Judul']]) ? $map[$row['Judul']] : 'default.jpeg';
?>
    <div class="cert-card">
        <img src="assets/<?php echo $gambar; ?>" alt="">
        <h3><?php echo $row['Judul']; ?></h3>
        <p>Tahun <?php echo $row['Tahun']; ?></p>
    </div>

<?php } ?>

</div>

    <footer>
        <p>© 2025 Nur Aliyya | Portfolio Website</p>
    </footer>

</body>
</html>
```
Kode ini merupakan implementasi halaman utama website portofolio yang terintegrasi dengan database menggunakan PHP dan MySQL. Pada bagian awal, file conn.php di-include untuk menghubungkan aplikasi dengan database. Data sertifikat diambil menggunakan query SELECT * FROM sertifikat, kemudian ditampilkan secara dinamis menggunakan perulangan while. Struktur HTML terdiri dari beberapa bagian utama, yaitu navbar, hero (beranda), skills, pengalaman, dan sertifikat. Navbar berisi menu navigasi untuk berpindah ke setiap section. Bagian hero menampilkan profil singkat, deskripsi diri, serta gambar.

Section skills menampilkan kemampuan dalam bentuk progress bar, sedangkan bagian pengalaman menampilkan riwayat kegiatan dalam bentuk card yang berisi gambar dan deskripsi. Pada bagian sertifikat, data diambil dari database dan ditampilkan dalam bentuk card. Gambar sertifikat ditentukan menggunakan array mapping berdasarkan judul sertifikat. Secara keseluruhan, kode ini menggabungkan HTML, CSS, dan PHP untuk menghasilkan website portofolio yang dinamis, terstruktur, dan mudah dikembangkan.

3. style.css
```
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #fff0f6;
    color: #333;
}

.navbar {
    position: sticky;
    top: 20px;
    width: 85%;
    margin: 20px auto;
    padding: 15px 30px;
    background: rgba(255, 2, 145, 0.258);
    border-radius: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.navbar a {
    text-decoration: none;
    margin-left: 20px;
    color: #c2185b;
    font-weight: 500;
}

.navbar a:hover {
    color: #ff4da6;
}

.hero {
    text-align: center;
    padding: 80px 20px;
}

.hero h1 {
    font-size: 36px;
}

.tagline {
    font-size: 18px;
    font-weight: 500;
    color: #d63384;
    margin: 10px 0 15px 0;
}

.hero p {
    font-size: 18px;
    line-height: 1.6;
    max-width: 800px;
    margin: auto;
}

.profile {
    width: 350px;
    height: 350px;
    object-fit: cover;
    border-radius: 50%;
    display: block;
    margin: 30px auto;
}

/* ================= SKILLS ================= */
.skills {
    padding: 60px 20px;
    background: #ffe6f0;
}

.skills h2 {
    text-align: center;
    margin-bottom: 40px;
    color: #d63384;
}

.skill {
    max-width: 700px;
    margin: 20px auto;
}

.skill-info {
    display: flex;
    justify-content: space-between;
    margin-bottom: 5px;
}

.progress {
    width: 100%;
    height: 15px;
    background: #ffd6e7;
    border-radius: 20px;
    overflow: hidden;
}

.progress-bar {
    height: 100%;
    background: linear-gradient(90deg, #ff4da6, #ff85c1);
    border-radius: 20px;
}

/* ================= PENGALAMAN ================= */
.Pengalaman {
    background: linear-gradient(135deg, #ffe6f0, #ffcce0);
    padding: 60px 20px;
}

.Pengalaman h2 {
    text-align: center;
    margin-bottom: 40px;
    color: #d63384;
}

.exp-card {
    display: flex;
    align-items: center;
    gap: 25px;
    background: white;
    padding: 25px;
    border-radius: 20px;
    box-shadow: 0 8px 20px rgba(214, 51, 132, 0.2);
    transition: 0.3s ease;
    max-width: 900px;
    margin: 20px auto;
}

.exp-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(214, 51, 132, 0.3);
}

.exp-card img {
    width: 300px;
    height: 300px;
    object-fit: cover;
    border-radius: 15px;
}

.exp-content {
    text-align: left;
}

.exp-content h3 {
    color: #c2185b;
    font-size: 18px;
}

.year {
    font-size: 15px;
    color: #ff4da6;
    margin: 4px 0 8px 0;
}

/* ================= SERTIFIKAT ================= */
.Sertifikat {
    padding: 60px 20px;
    background: #fff0f6;
}

.Sertifikat h2 {
    text-align: center;
    margin-bottom: 40px;
    color: #d63384;
}

.cert-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    max-width: 1100px;
    margin: auto;
}

.cert-card {
    background: white;
    padding: 20px;
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 8px 20px rgba(214, 51, 132, 0.15);
    transition: 0.3s;
}

.cert-card:hover {
    transform: translateY(-5px);
}

.cert-card img {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 15px;
    margin-bottom: 10px;
}

footer {
    text-align: center;
    padding: 20px;
    background: #ffcce0;
    margin-top: 40px;
}

@media (max-width: 768px) {
    .exp-card {
        flex-direction: column;
        text-align: center;
    }

    .exp-card img {
        width: 150px;
        height: 150px;
    }
}
```
CSS untuk merancang tampilan website portofolio yang modern, responsif, dan bernuansa warna pink. Pengaturan awal dilakukan dengan reset margin, padding, serta penggunaan box-sizing: border-box agar tata letak lebih konsisten. Bagian body mengatur warna latar dan teks utama agar nyaman dibaca. Navbar dibuat menggunakan posisi sticky sehingga tetap terlihat saat scroll, dilengkapi efek transparan, bayangan, dan hover pada link. Bagian hero menampilkan judul, deskripsi, dan gambar profil berbentuk lingkaran.

Section skills menampilkan kemampuan dalam bentuk progress bar dengan gradasi warna. Bagian pengalaman menggunakan card berbasis flexbox dengan efek hover untuk meningkatkan interaktivitas. Sementara itu, bagian sertifikat menggunakan CSS Grid agar tampil rapi dan responsif di berbagai ukuran layar. Media query digunakan untuk menyesuaikan tampilan pada perangkat mobile, khususnya pada layout pengalaman agar lebih fleksibel. Secara keseluruhan, desain ini mengutamakan tampilan yang bersih, konsisten, dan mudah digunakan.
