<?php
include "koneksi.php"; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dinus Sphere</title>
    <link rel="icon" href="img/logo.png">
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    />
    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous"
    
    >

    <link href="https://fonts.googleapis.com/css2?family=Playfair Display&display=swap" rel="stylesheet">
<style>
    .navbar-brand {
    font-family: 'Playfair Display', serif;
    }

.dark-mode {
    background-color: #121212 !important;
    color: #f5f5f5 !important;
}

.dark-mode .navbar-brand {
    color: #ffffff !important;
}

.dark-mode footer i {
    color: #ffffff !important;
}

.dark-mode .card-footer small {
    color: #ffffff !important;
}

.dark-mode .navbar {
    background-color: #1f1f1f !important;
}

.dark-mode .nav-link {
    color: #ddd !important;
}

.dark-mode #hero {
    background-color: #1c1c1c !important;
}

.dark-mode .card {
    background-color: #2a2a2a !important;
    color: #eee !important;
}

.dark-mode .card-footer {
    background-color: #1f1f1f !important;
    color: #ccc !important;
}

.dark-mode #gallery {
    background-color: #1a1a1a !important;
}

.dark-mode footer {
    background-color: #1f1f1f !important;
    color: #aaa !important;
}


</style>
</head>
<body>
    <header style="padding: 10px 20px;">
    <table border="0" width="100%">
    <tr>
        <td align="left" width="200" style="padding-left: 40px;">
        <img src="https://dinus.ac.id/wp-content/uploads/2024/11/Logo-Web-Udinus-Biru.png" 
                alt="Logo UDINUS" 
                width="200">
        </td>
        <td align="right">
        </td>
    </tr>
    </table>
</header>
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
        <div class="container">
        <a class="navbar-brand" href="#"style="margin-left: 20px;">
    DINUS SPHERE
</a>
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
            <li class="nav-item">
               <a class="nav-link" href="#hero">Home</a>

            </li>
            <li class="nav-item">
                <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="#profile">Profile</a>
        </li>
            <li class="nav-item">
            <a class="nav-link" href="login.php" target="_blank">Login</a>
        </li>
        </ul>
            <div class="theme-buttons d-flex ms-3">
    <button id="darkBtn" class="btn btn-dark px-3 rounded-0 rounded-start">
    <i class="bi bi-moon-fill"></i>
    </button>
    <button id="lightBtn" class="btn btn-info px-3 rounded-0 rounded-end">
    <i class="bi bi-brightness-high-fill"></i>
    </button>
</div>

        </div>
        </div>
        

    </nav>

    <section id="hero" class="text-center p-5 bg-info-subtle  text-sm-start">
    <div class="container">
    <div class="d-sm-flex align-items-center justify-content-between">
        <div>
        <h1 class="fw-bold display-6" style="font-size: 3rem; font-style: italic;">
            Portal Informasi dan Kegiatan Universitas Dian Nuswantoro
        </h1>
        <h4 class="lead" style="font-size: 1.2rem;">
            Menyajikan berita, prestasi, dan dokumentasi aktivitas akademik UDINUS.
        </h4>
        <h5 class="lead" style="font-size: 1.2rem;">
            <b>"Ciptakan pengalaman baru dalam mengenal dunia kampus secara digital."</b>
        <h6>
                <span id="tanggal"></span>
                <span id="jam"></span>
            </h6>
        </h5>
    
      </div>
      <div class="image-container">
        <img src="https://i.ytimg.com/vi/V2Goys19z6w/oar2.jpg?sqp=-oaymwEYCJUDENAFSFqQAgHyq4qpAwcIARUAAIhC&rs=AOn4CLCbesvj1Q7TfMmMB2vr5Ver6eVNgQ" 
              alt="gedung udinus" class="cropped-img">
      </div>
    </div>
  </div>
</section>

<style>
  .navbar-brand {
    font-family: 'Playfair Display', serif;
  }

  
  .image-container {
    width: 380px;
    height: 400px;
    overflow: hidden;
    border-radius: 10px; 
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
  }

  .cropped-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
  }

  
  @media (max-width: 768px) {
    #hero .container {
      display: flex;
      flex-direction: column;
      align-items: center; 
      text-align: center;  
    }

    #hero {
      padding-left: 15px;
      padding-right: 15px;
    }

    .image-container {
      margin-top: 20px;
      width: 300px;
      height: 300px;
      display: flex;
      justify-content: center;
      align-items: center;
      margin-left: auto;
      margin-right: auto; 
    }

    .cropped-img {
      width: 100%;
      height: auto;
      object-fit: cover;
    }
  }
</style>


    <!-- article begin -->
<section id="article" class="text-center p-5">
  <div class="container">
    <h1 class="fw-bold display-4 pb-3">article</h1>
    <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
      <?php
      $sql = "SELECT * FROM article ORDER BY tanggal DESC";
      $hasil = $conn->query($sql); 

      while($row = $hasil->fetch_assoc()){
      ?>
        <div class="col">
          <div class="card h-100">
            <img src="img/<?= $row["gambar"]?>" class="card-img-top" alt="..." />
            <div class="card-body">
              <h5 class="card-title"><?= $row["judul"]?></h5>
              <p class="card-text">
                <?= $row["isi"]?>
              </p>
            </div>
            <div class="card-footer">
              <small class="text-body-secondary">
                <?= $row["tanggal"]?>
              </small>
            </div>
          </div>
        </div>
        <?php
      }
      ?> 
    </div>
  </div>
</section>
<!-- article end -->

    <section id="gallery" class="text-center p-5 bg-info-subtle">
  <div class="container">
    <h1 class="fw-bold display-4 pb-3">Gallery</h1>
    <div id="carouselExample" class="carousel slide">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="https://dinus.ac.id/wp-content/uploads/2025/10/FOTO-BERSAMA-3.jpg" class="d-block w-100" alt="Smash Kemenangan! Atlet Voli Udinus Raih Gelar Juara dan Penghargaan di Livoma 2025" />
        </div>
        <div class="carousel-item">
          <img src="https://dinus.ac.id/wp-content/uploads/2025/10/FIK-Fair-2025-Hadirkan-Ruang-Kolaborasi-Generasi-Muda-dalam-Navigasi-Masa-Depan-Cerdas-980x653.jpeg" class="d-block w-100" alt="fik fair 2025-hadirkan ruang kolaborasigenerasi muda dalam navigasi masa depan" />
        </div>
        <div class="carousel-item">
          <img src="https://dinus.ac.id/wp-content/uploads/2025/10/Komitmen-Perkuat-Keamanan-Siber-Udinus-Resmi-Tergabung-dalam-TTIS-BSSN-1080x675.jpeg" class="d-block w-100" alt="udinus siber" />
        </div>
        <div class="carousel-item">
          <img src="https://dinus.ac.id/wp-content/uploads/2025/10/Prodi-Akuntansi-Udinus-Bekali-Mahasiswa-Ilmu-Penilaian-dan-Audit-Riset-980x551.jpeg" class="d-block w-100" alt="audit riset" />
        </div>
        <div class="carousel-item">
          <img src="https://cdn.antaranews.com/cache/800x533/2021/02/01/udinus-1.jpg" class="d-block w-100" alt="gedung" />
        </div>
      </div> 

      <button
        class="carousel-control-prev"
        type="button"
        data-bs-target="#carouselExample"
        data-bs-slide="prev"
      >
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>

      <button
        class="carousel-control-next"
        type="button"
        data-bs-target="#carouselExample"
        data-bs-slide="next"
      >
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </div>
</section>

<!-- Section Schedule -->
<section id="schedule" class="text-center p-5 bg-white">
  <div class="container">
    <h1 class="fw-bold display-5 pb-2 text-dark">Schedule</h1>
    
    <p id="jamSekarang" class="text-secondary mb-4" style="font-size: 1.1rem;"></p>
    <p id="quote" class="fw-semibold text-secondary fst-italic mb-4"></p>

    <div class="row justify-content-center row-cols-1 row-cols-md-4 g-4 text-center">



      <!-- Senin -->
      <div class="col">
        <div class="card h-100 bg-primary text-white border-0 shadow">

          <div class="card-body">
            <h5 class="card-title fw-semibold">Senin</h5>
            <p class="card-text mb-1">10.00–12.00 | Probabilitas & Statistik | H.5.11</p>
            <p class="card-text">16.00–18.00 | Logika Informatika | H.3.9</p>
          </div>
        </div>
      </div>

      <!-- Selasa -->
      <div class="col">
        <div class="card h-100 bg-info text-white border-0 shadow">
          <div class="card-body">
            <h5 class="card-title fw-semibold">Selasa</h5>
            <p class="card-text mb-1">10.20–12.00 | Basis Data | D.2.K</p>
            <p class="card-text">12.30–14.10 | Pemrograman Web | D.2.J</p>
          </div>
        </div>
      </div>

      <!-- Rabu -->
      <div class="col">
        <div class="card h-100 bg-primary text-white border-0 shadow">
          <div class="card-body">
            <h5 class="card-title fw-semibold">Rabu</h5>
            <p class="card-text mb-1">09.30–12.00 | Rekayasa Perangkat Lunak | H.3.10</p>
            <p class="card-text">12.30–15.00 | Kriptografi | H.5.9</p>
          </div>
        </div>
      </div>

      <!-- Kamis -->
      <div class="col">
        <div class="card h-100 bg-info text-white border-0 shadow">
          <div class="card-body">
            <h5 class="card-title fw-semibold">Kamis</h5>
            <p class="card-text mb-1">10.20–12.00 | Basis Data | H.5.6</p>
            <p class="card-text">12.30–15.00 | Sistem Operasi | H.3.10</p>
          </div>
        </div>
      </div>

      <!-- Jumat -->
      <div class="col">
        <div class="card h-100 bg-primary text-white border-0 shadow">
          <div class="card-body">
            <h5 class="card-title fw-semibold">Jumat</h5>
            <p class="card-text">13.00–15.00 | Penambangan Data | H.4.3</p>
          </div>
        </div>
      </div>

      <!-- Sabtu -->
      <div class="col">
        <div class="card h-100 bg-info text-white border-0 shadow">
          <div class="card-body">
            <h5 class="card-title fw-semibold">Sabtu</h5>
            <p class="card-text mb-1">09.00–12.00 | DNCC (Game BTNG)</p>
            <p class="card-text">13.00–15.00 | DNCC (Web BTNG)</p>
          </div>
        </div>
      </div>

      <!-- Minggu -->
      <div class="col">
        <div class="card h-100 bg-primary text-white border-0 shadow">
          <div class="card-body">
            <h5 class="card-title fw-semibold">Minggu</h5>
            <p class="card-text fst-italic">Tidak ada jadwal</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<style>
#schedule .card {
  transition: transform 0.3s ease-in-out;
}
#schedule .card:hover {
  transform: scale(1.05);
}

/* Dark mode */
.dark-mode #schedule {
  background-color: #121212 !important;
}
.dark-mode #schedule h1 {
  color: #fff !important;
}
.dark-mode #schedule .card.bg-info {
  background-color: #1e3a5f !important;
  color: #fff !important;
}
.dark-mode #schedule .card.bg-primary {
  background-color: #0d47a1 !important;
  color: #fff !important;
}

</style>
<!-- ==== PROFILE SECTION ==== -->

<section id="profile" class="py-5 bg-info-subtle">
  <div class="container">
    <h1 class="fw-bold text-center mb-5 text-dark">Profil Mahasiswa</h1>

    <div class="row justify-content-center align-items-center bg-white rounded-4 shadow-lg p-4 profile-card">

      <!-- FOTO -->
      <div class="col-md-4 text-center mb-4 mb-md-0">
        <img 
          src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEjluMd_RWVKwfEtkIg1F2oRCYFj_M7MGRaL_zGXkLRDRkoRupdhRaPLF5da_H4nWAPBHXddUMe1h-O7qt-Os0XLGnZJdq1ytgoqLu_F5R9vrN_ABr41smKkZKNMXAcMAT2IfzPuIlnf46ovcFeRvfftMexleOqZNKKaHc0AvGI7iUfj57g/s1600/1000166564.jpg"
          alt="Foto Mahasiswa"
          class="rounded-circle shadow-sm img-fluid"
          style="width: 200px; height: 200px; object-fit: cover;"
        >
        
      </div>

      <!-- DATA DIRI -->
      <div class="col-md-6">
        <table class="table table-borderless mb-0">
          <tbody>
            <tr>
              <th scope="row" class="text-secondary">Nama</th>
              <td>: Audina Citra Hapsari</td>
            </tr>
            <tr>
              <th scope="row" class="text-secondary">NIM</th>
              <td>: A11.2024.15724</td>
            </tr>
            <tr>
              <th scope="row" class="text-secondary">Program Studi</th>
              <td>: Teknik Informatika</td>
            </tr>
            <tr>
              <th scope="row" class="text-secondary">Email</th>
              <td>: 
                <a href="mailto:chongyun.qw@gmail.com" class="text-decoration-none text-dark">
                  chongyun.qw@gmail.com
                </a>
              </td>
            </tr>
            <tr>
              <th scope="row" class="text-secondary">Telepon</th>
              <td>: 085802750633</td>
            </tr>
            <tr>
              <th scope="row" class="text-secondary">Alamat</th>
              <td>: Jalan Mentawai III, Kabupaten Semarang</td>
            </tr>
          </tbody>
        </table>

        <p class="mt-4">
          Halo, saya mahasiswa Universitas Dian Nuswantoro dari Program Studi Teknik Informatika. 
          Saya memiliki ketertarikan dalam pengembangan web dan teknologi digital.
        </p>

        <a href="https://wa.me/6285802750633" target="_blank" class="btn btn-primary px-4 mt-2 contact-btn">
          <i class="bi bi-whatsapp"></i> Contact
        </a>
      </div>
    </div>
  </div>
</section>



<style>

#profile {
  transition: all 0.3s ease;
}


.dark-mode #profile {
  background-color: #000 !important;
  color: #fff !important;
}
.dark-mode #profile h1 {
  color: #fff !important;
}
.dark-mode #profile .profile-card {
  background-color: #111 !important;
  color: #fff !important;
}


.dark-mode #profile table {
  background-color: transparent !important;
}
.dark-mode #profile th,
.dark-mode #profile td {
  background-color: transparent !important;
  color: #fff !important;
}

.dark-mode #profile a {
  color: #aad4ff !important;
}
.dark-mode #profile .text-secondary,
.dark-mode #profile .text-muted {
  color: #ccc !important;
}


.dark-mode #profile .contact-btn {
  background-color: #0d6efd !important;
  color: #fff !important;
  border: none;
}
.dark-mode #profile .contact-btn:hover {
  background-color: #2a7fff !important;
}

.dark-mode .navbar-toggler {
  border-color: #fff !important; /* pinggir tombolnya putih */
}

.dark-mode .navbar-toggler-icon {
  background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='white' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E") !important;
}


</style>



    <footer class="text-center p-5">
      <div> 
        <a href="https:/www.instagram.com/udinusofficial">
          <i class="bi bi-instagram h2 p-2 text-dark"></i
        ></a>
        <a href="https://twitter.com/udinusofficial">
          <i class="bi bi-twitter h2 p-2 text-dark"></i
        ></a>
        <a href="https://wa.me/+6285802750633"
          ><i class="bi bi-whatsapp h2 p-2 text-dark"></i
        ></a>
      </div>
      <div>Audina Citra Hapsari &copy; 2025</div>
    </footer>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous" ></script>
      <script type="text/javascript">
    window.setTimeout("tampilwaktu()", 1000);

    function tampilwaktu() {
      let waktu = new Date();
      let bulan = waktu.getMonth() + 1;

      setTimeout("tampilwaktu()", 1000);
      document.getElementById("tanggal").innerHTML = waktu.getDate() + "/" + bulan + "/" + waktu.getFullYear();
      document.getElementById("jam").innerHTML = waktu.getHours() + ":" + waktu.getMinutes() + ":" + waktu.getSeconds();
    }
    
  
  const darkBtn = document.getElementById("darkBtn");
  const lightBtn = document.getElementById("lightBtn");

  darkBtn.addEventListener("click", () => {
    document.body.classList.add("dark-mode");
    localStorage.setItem("theme", "dark");
  });

  lightBtn.addEventListener("click", () => {
    document.body.classList.remove("dark-mode");
    localStorage.setItem("theme", "light");
  });

  
  if (localStorage.getItem("theme") === "dark") {
    document.body.classList.add("dark-mode");
  }
function updateJam() {
  const now = new Date();
  const jam = now.toLocaleTimeString("id-ID", {
    hour: "2-digit",
    minute: "2-digit",
    second: "2-digit",
  });
  const elemenJam = document.getElementById("jamSekarang");
  if (elemenJam) {
    elemenJam.textContent = jam;
  }
}
setInterval(updateJam, 1000);
updateJam();

const quotes = [
     "Setiap proses belajar membutuhkan waktu, yang penting terus berusaha.",
  "Jangan takut mencoba hal baru, dari situ kemampuanmu tumbuh.",
  "Konsistensi lebih berharga daripada semangat yang sebentar.",
  "Kesalahan adalah bagian dari perjalanan menuju pemahaman.",
  "Belajar bukan soal cepat, tapi soal tidak berhenti.",
  "Mulailah dari yang kamu bisa, bukan dari yang kamu pikir sulit.",
  "Tidak ada hasil tanpa proses yang dijalani dengan sabar.",
  "Kedisiplinan kecil hari ini akan menjadi kebiasaan besar di masa depan."
  ];

  const elemenQuote = document.getElementById("quote");
  if (elemenQuote) {
    const acak = Math.floor(Math.random() * quotes.length);
    elemenQuote.textContent = quotes[acak];
  }

</script>
<script>
document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', function () {
        
        // Kalau klik Login
        if (this.getAttribute('href') === 'login.php') {
            window.location.href = 'login.php';
        }

        // Tutup menu HP
        const navbar = document.querySelector('.navbar-collapse');
        if (navbar.classList.contains('show')) {
            new bootstrap.Collapse(navbar).hide();
        }
    });
});
</script>

</body>
</html>



  </body>
</html>

