


<?php
include '../includes/db.php';  // Koneksi database

// Query statistik (sama seperti dashboard admin)
$total_warga = $conn->query("SELECT COUNT(*) AS total FROM warga")->fetch_assoc()['total'];
$laki_laki = $conn->query("SELECT COUNT(*) AS count FROM warga WHERE jenis_kelamin='Laki-laki'")->fetch_assoc()['count'];
$perempuan = $conn->query("SELECT COUNT(*) AS count FROM warga WHERE jenis_kelamin='Perempuan'")->fetch_assoc()['count'];
$menikah = $conn->query("SELECT COUNT(*) AS count FROM warga WHERE status_perkawinan='Menikah'")->fetch_assoc()['count'];
$belum_menikah = $conn->query("SELECT COUNT(*) AS count FROM warga WHERE status_perkawinan='Belum Menikah'")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Warga Desa Maju</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Dewi
  * Template URL: https://bootstrapmade.com/dewi-free-multi-purpose-html-template/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
  <div class="container-fluid container-xl position-relative d-flex align-items-center">

    <a href="index.php" class="logo d-flex align-items-center me-auto">
      <!-- Uncomment the line below if you also wish to use an image logo -->
      <!-- <img src="assets/img/logo.png" alt=""> -->
      <h1 class="sitename">Desa Maju</h1>
    </a>

    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a href="#hero" class="active">Beranda</a></li>
        <li><a href="#about">Tentang Desa</a></li>
        <li><a href="#stats">Statistik Warga</a></li>
        <li><a href="#services">Layanan</a></li>
        <li><a href="#features">Fitur</a></li>
        <li><a href="#team">Tim Desa</a></li>
        <li><a href="#contact">Kontak</a></li>
      </ul>
      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>

    <a class="cta-btn" href="#about">Pelajari Lebih Lanjut</a>

  </div>
</header>

<main class="main">

  <!-- Hero Section -->
  <section id="hero" class="hero section dark-background">

    <img src="assets/img/hero-bg.jpg" alt="Pemandangan Desa Maju" data-aos="fade-in">

    <div class="container d-flex flex-column align-items-center">
      <h2 data-aos="fade-up" data-aos-delay="100">SELAMAT DATANG DI DESA MAJU</h2>
      <p data-aos="fade-up" data-aos-delay="200">Sistem Data Warga Desa yang Modern dan Terpercaya untuk Kesejahteraan Masyarakat</p>
      <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
        <a href="#about" class="btn-get-started">Mulai Jelajahi</a>
       
      </div>
    </div>

  </section><!-- /Hero Section -->

   <!-- About Section -->
    <section id="about" class="about section">

      <div class="container">

        <div class="row gy-4">
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <h3>Desa Maju: Harmoni Antara Tradisi dan Inovasi</h3>
            <img src="https://source.unsplash.com/featured/?village,community" class="img-fluid rounded-4 mb-4" alt="Komunitas Desa Maju">
            <p>Desa Maju terletak di Kecamatan Sukamaju, Kabupaten Majuberjaya, Provinsi Harmonia. Didirikan pada tahun 1990 oleh para pendiri yang visioner, desa ini awalnya adalah lahan pertanian yang subur. Seiring waktu, Desa Maju berkembang menjadi komunitas modern yang menjaga keseimbangan antara tradisi dan inovasi. Luas wilayah: 1.250 hektar, dengan topografi dataran rendah yang cocok untuk pertanian dan perkebunan.</p>
            <p>Visinya adalah menjadi desa mandiri, sejahtera, dan berkelanjutan yang menjadi contoh pembangunan pedesaan di Indonesia. Misi utamanya meliputi peningkatan kualitas hidup warga melalui pendidikan, kesehatan, dan ekonomi; pelestarian budaya lokal; pengembangan infrastruktur ramah lingkungan; serta pendorongan partisipasi masyarakat dalam pembangunan.</p>
          </div>
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="250">
            <div class="content ps-0 ps-lg-5">
              <p class="fst-italic">
                Desa Maju berkomitmen untuk kemajuan bersama melalui program-program pembangunan yang inklusif dan berkelanjutan.
              </p>
              <ul>
                <li><i class="bi bi-check-circle-fill"></i> <span>Pendidikan berkualitas untuk anak-anak desa.</span></li>
                <li><i class="bi bi-check-circle-fill"></i> <span>Kesehatan masyarakat yang terjangkau dan modern.</span></li>
                <li><i class="bi bi-check-circle-fill"></i> <span>Pengembangan ekonomi lokal melalui potensi pertanian dan kerajinan.</span></li>
              </ul>
              <p>
                Struktur pemerintahan desa dipimpin oleh Kepala Desa Bapak Ahmad Santoso, didukung oleh Wakil Kepala Desa Ibu Siti Nurhaliza, Sekretaris Bapak Rudi Hartono, dan Bendahara Ibu Dewi Lestari. BPD (Badan Permusyawaratan Desa) terdiri dari 9 anggota, serta Tim PKK yang aktif dalam kesehatan dan pendidikan.
              </p>

              <div class="position-relative mt-4">
                <img src="https://source.unsplash.com/featured/?village,meeting" class="img-fluid rounded-4" alt="Pertemuan Warga Desa">
                <a href="https://www.youtube.com/watch?v=Y7f98aduVJ8" class="glightbox pulsating-play-btn"></a>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /About Section -->

    <!-- Stats Section -->
    <section id="stats" class="stats section light-background">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-3 col-md-6">
            <div class="stats-item d-flex align-items-center w-100 h-100">
              <i class="bi bi-people color-blue flex-shrink-0"></i>
              <div>
                <span data-purecounter-start="0" data-purecounter-end="<?php echo $total_warga; ?>" data-purecounter-duration="1" class="purecounter"></span>
                <p>Total Warga</p>
              </div>
            </div>
          </div><!-- End Stats Item -->

          <div class="col-lg-3 col-md-6">
            <div class="stats-item d-flex align-items-center w-100 h-100">
              <i class="bi bi-gender-male color-orange flex-shrink-0"></i>
              <div>
                <span data-purecounter-start="0" data-purecounter-end="<?php echo $laki_laki; ?>" data-purecounter-duration="1" class="purecounter"></span>
                <p>Laki-laki</p>
              </div>
            </div>
          </div><!-- End Stats Item -->

          <div class="col-lg-3 col-md-6">
            <div class="stats-item d-flex align-items-center w-100 h-100">
              <i class="bi bi-gender-female color-green flex-shrink-0"></i>
              <div>
                <span data-purecounter-start="0" data-purecounter-end="<?php echo $perempuan; ?>" data-purecounter-duration="1" class="purecounter"></span>
                <p>Perempuan</p>
              </div>
            </div>
          </div><!-- End Stats Item -->

          <div class="col-lg-3 col-md-6">
            <div class="stats-item d-flex align-items-center w-100 h-100">
              <i class="bi bi-heart color-pink flex-shrink-0"></i>
              <div>
                <span data-purecounter-start="0" data-purecounter-end="<?php echo $menikah; ?>" data-purecounter-duration="1" class="purecounter"></span>
                <p>Menikah</p>
              </div>
            </div>
          </div><!-- End Stats Item -->

        </div>

      </div>

    </section><!-- /Stats Section -->


      <!-- Services Section -->
    <section id="services" class="services section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Layanan Desa</h2>
        <p>Layanan Unggulan untuk Warga Desa Maju</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-5">

          <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
            <div class="service-item">
              <div class="img">
                <img src="assets/img/services-2.jpg" class="img-fluid" alt="Pendidikan">
              </div>
              <div class="details position-relative">
                <div class="icon">
                  <i class="bi bi-book"></i>
                </div>
                <a href="#" class="stretched-link">
                  <h3>Pendidikan</h3>
                </a>
                <p>Program pendidikan berkualitas untuk anak-anak desa, termasuk bantuan sekolah dan kursus keterampilan.</p>
              </div>
            </div>
          </div><!-- End Service Item -->

          <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
            <div class="service-item">
              <div class="img">
                <img src="assets/img/services-1.jpg" class="img-fluid" alt="Kesehatan">
              </div>
              <div class="details position-relative">
                <div class="icon">
                  <i class="bi bi-heart-pulse"></i>
                </div>
                <a href="#" class="stretched-link">
                  <h3>Kesehatan</h3>
                </a>
                <p>Puskesmas desa menyediakan layanan kesehatan terjangkau, vaksinasi, dan program kesehatan ibu-anak.</p>
              </div>
            </div>
          </div><!-- End Service Item -->

          <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="400">
            <div class="service-item">
              <div class="img">
                <img src="assets/img/services-3.jpg" class="img-fluid" alt="Ekonomi">
              </div>
              <div class="details position-relative">
                <div class="icon">
                  <i class="bi bi-graph-up"></i>
                </div>
                <a href="#" class="stretched-link">
                  <h3>Pengembangan Ekonomi</h3>
                </a>
                <p>Bantuan modal usaha, pelatihan wirausaha, dan pemasaran produk lokal seperti kopi dan kerajinan tangan.</p>
              </div>
            </div>
          </div><!-- End Service Item -->

        </div>

      </div>

    </section><!-- /Services Section -->

    
       <!-- Features Section -->
    <section id="features" class="features section">

      <div class="container">

        <ul class="nav nav-tabs row  d-flex" data-aos="fade-up" data-aos-delay="100">
          <li class="nav-item col-3">
            <a class="nav-link active show" data-bs-toggle="tab" data-bs-target="#features-tab-1">
              <i class="bi bi-binoculars"></i>
              <h4 class="d-none d-lg-block">Sistem Data Warga</h4>
            </a>
          </li>
          <li class="nav-item col-3">
            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#features-tab-2">
              <i class="bi bi-box-seam"></i>
              <h4 class="d-none d-lg-block">Administrasi Online</h4>
            </a>
          </li>
          <li class="nav-item col-3">
            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#features-tab-3">
              <i class="bi bi-brightness-high"></i>
              <h4 class="d-none d-lg-block">Transparansi Data</h4>
            </a>
          </li>
          <li class="nav-item col-3">
            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#features-tab-4">
              <i class="bi bi-command"></i>
              <h4 class="d-none d-lg-block">Partisipasi Warga</h4>
            </a>
          </li>
        </ul><!-- End Tab Nav -->

        <div class="tab-content" data-aos="fade-up" data-aos-delay="200">

          <div class="tab-pane fade active show" id="features-tab-1">
            <div class="row">
              <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                <h3>Sistem Data Warga Terintegrasi</h3>
                <p class="fst-italic">
                  Database warga yang akurat dan terupdate untuk mendukung pembangunan desa.
                </p>
                <ul>
                  <li><i class="bi bi-check2-all"></i> <span>Pencatatan data demografi warga secara real-time.</span></li>
                  <li><i class="bi bi-check2-all"></i> <span>Statistik populasi untuk perencanaan program desa.</span></li>
                  <li><i class="bi bi-check2-all"></i> <span>Akses mudah untuk administrasi kependudukan.</span></li>
                </ul>
                <p>
                  Sistem ini memungkinkan pemerintah desa mengelola data warga dengan efisien, memastikan setiap warga tercatat dan mendapat layanan yang tepat sesuai kebutuhan desa.
                </p>
              </div>
              <div class="col-lg-6 order-1 order-lg-2 text-center">
                <img src="public/assets/img/services.jpg" alt="Sistem Data Warga" class="img-fluid">
              </div>
            </div>
          </div><!-- End Tab Content Item -->

          <div class="tab-pane fade" id="features-tab-2">
            <div class="row">
              <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                <h3>Administrasi Online yang Mudah</h3>
                <p>
                  Layanan administrasi kependudukan dapat dilakukan secara online, mengurangi birokrasi dan waktu tunggu.
                </p>
                <p class="fst-italic">
                  Dari rumah saja, warga dapat mengurus surat-surat penting tanpa harus datang ke kantor desa.
                </p>
                <ul>
                  <li><i class="bi bi-check2-all"></i> <span>Pengajuan surat keterangan secara daring.</span></li>
                  <li><i class="bi bi-check2-all"></i> <span>Verifikasi data warga melalui aplikasi.</span></li>
                  <li><i class="bi bi-check2-all"></i> <span>Pemrosesan cepat dan transparan.</span></li>
                  <li><i class="bi bi-check2-all"></i> <span>Integrasi dengan sistem pemerintah pusat.</span></li>
                </ul>
              </div>
              <div class="col-lg-6 order-1 order-lg-2 text-center">
                <img src="https://source.unsplash.com/featured/?online,administration" alt="Administrasi Online" class="img-fluid">
              </div>
            </div>
          </div><!-- End Tab Content Item -->

          <div class="tab-pane fade" id="features-tab-3">
            <div class="row">
              <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                <h3>Transparansi Data untuk Semua</h3>
                <p>
                  Data warga dapat diakses secara transparan oleh masyarakat, meningkatkan kepercayaan dan partisipasi.
                </p>
                <ul>
                  <li><i class="bi bi-check2-all"></i> <span>Publikasi statistik warga secara terbuka.</span></li>
                  <li><i class="bi bi-check2-all"></i> <span>Laporan kegiatan desa yang dapat diakses publik.</span></li>
                  <li><i class="bi bi-check2-all"></i> <span>Pemantauan penggunaan anggaran desa.</span></li>
                </ul>
                <p class="fst-italic">
                  Transparansi ini memastikan bahwa setiap program desa dilakukan dengan akuntabilitas tinggi.
                </p>
              </div>
              <div class="col-lg-6 order-1 order-lg-2 text-center">
                <img src="https://source.unsplash.com/featured/?transparency,data" alt="Transparansi Data" class="img-fluid">
              </div>
            </div>
          </div><!-- End Tab Content Item -->

          <div class="tab-pane fade" id="features-tab-4">
            <div class="row">
              <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                <h3>Partisipasi Warga dalam Pembangunan</h3>
                <p>
                  Sistem ini mendorong warga untuk aktif berpartisipasi dalam kegiatan dan pengambilan keputusan desa.
                </p>
                <p class="fst-italic">
                  Melalui platform ini, warga dapat memberikan masukan dan terlibat langsung.
                </p>
                <ul>
                  <li><i class="bi bi-check2-all"></i> <span>Forum diskusi online untuk warga.</span></li>
                  <li><i class="bi bi-check2-all"></i> <span>Pemungutan suara untuk program desa.</span></li>
                  <li><i class="bi bi-check2-all"></i> <span>Pelaporan masalah desa secara langsung.</span></li>
                </ul>
              </div>
              <div class="col-lg-6 order-1 order-lg-2 text-center">
                <img src="https://source.unsplash.com/featured/?community,participation" alt="Partisipasi Warga" class="img-fluid">
              </div>
            </div>
          </div><!-- End Tab Content Item -->

        </div>

      </div>

    </section><!-- /Features Section -->

        <!-- Services 2 Section -->
    <section id="services-2" class="services-2 section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Layanan Tambahan Desa</h2>
        <p>Program Khusus untuk Kesejahteraan Warga Desa Maju</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="service-item d-flex position-relative h-100">
              <i class="bi bi-heart-pulse icon flex-shrink-0"></i>
              <div>
                <h4 class="title"><a href="#" class="stretched-link">Kesehatan Masyarakat</a></h4>
                <p class="description">Program kesehatan gratis termasuk pemeriksaan rutin, vaksinasi, dan edukasi gizi untuk semua warga desa.</p>
              </div>
            </div>
          </div><!-- End Service Item -->

          <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="service-item d-flex position-relative h-100">
              <i class="bi bi-book icon flex-shrink-0"></i>
              <div>
                <h4 class="title"><a href="#" class="stretched-link">Pendidikan Anak</a></h4>
                <p class="description">Bantuan pendidikan seperti beasiswa, kursus keterampilan, dan perpustakaan desa untuk anak-anak usia sekolah.</p>
              </div>
            </div>
          </div><!-- End Service Item -->

          <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-item d-flex position-relative h-100">
              <i class="bi bi-graph-up icon flex-shrink-0"></i>
              <div>
                <h4 class="title"><a href="#" class="stretched-link">Pengembangan UMKM</a></h4>
                <p class="description">Pelatihan wirausaha, modal usaha mikro, dan pemasaran produk lokal untuk meningkatkan ekonomi warga.</p>
              </div>
            </div>
          </div><!-- End Service Item -->

          <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="service-item d-flex position-relative h-100">
              <i class="bi bi-tree icon flex-shrink-0"></i>
              <div>
                <h4 class="title"><a href="#" class="stretched-link">Lingkungan dan Kebersihan</a></h4>
                <p class="description">Program penghijauan, pengelolaan sampah, dan gotong royong kebersihan lingkungan desa.</p>
              </div>
            </div>
          </div><!-- End Service Item -->

          <div class="col-md-6" data-aos="fade-up" data-aos-delay="500">
            <div class="service-item d-flex position-relative h-100">
              <i class="bi bi-people icon flex-shrink-0"></i>
              <div>
                <h4 class="title"><a href="#" class="stretched-link">Kegiatan Sosial dan Budaya</a></h4>
                <p class="description">Festival budaya, kegiatan olahraga, dan acara sosial untuk mempererat tali persaudaraan warga.</p>
              </div>
            </div>
          </div><!-- End Service Item -->

          <div class="col-md-6" data-aos="fade-up" data-aos-delay="600">
            <div class="service-item d-flex position-relative h-100">
              <i class="bi bi-hand-heart icon flex-shrink-0"></i>
              <div>
                <h4 class="title"><a href="#" class="stretched-link">Bantuan Sosial</a></h4>
                <p class="description">Bantuan untuk keluarga kurang mampu, lansia, dan penyandang disabilitas melalui program sosial desa.</p>
              </div>
            </div>
          </div><!-- End Service Item -->

        </div>

      </div>

    </section><!-- /Services 2 Section -->

   

   
    <!-- Team Section -->
    <section id="team" class="team section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Tim Desa</h2>
        <p>Kenali Pemimpin dan Pengurus Desa Maju</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-5">

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="member">
              <div class="pic"><img src="assets/img/team/team-3.jpg" class="img-fluid" alt="Kepala Desa"></div>
              <div class="member-info">
                <h4>Bapak Ahmad Santoso</h4>
                <span>Kepala Desa</span>
                <div class="social">
                  <a href=""><i class="bi bi-facebook"></i></a>
                  <a href=""><i class="bi bi-instagram"></i></a>
                  <a href=""><i class="bi bi-envelope"></i></a>
                </div>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="member">
              <div class="pic"><img src="assets/img/team/team-2.jpg" class="img-fluid" alt="Sekretaris Desa"></div>
              <div class="member-info">
                <h4>Ibu Dewi Lestari</h4>
                <span>Sekretaris Desa</span>
                <div class="social">
                  <a href=""><i class="bi bi-facebook"></i></a>
                  <a href=""><i class="bi bi-instagram"></i></a>
                  <a href=""><i class="bi bi-envelope"></i></a>
                </div>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="member">
              <div class="pic"><img src="assets/img/team/team-1.jpg" class="img-fluid" alt="Bendahara Desa"></div>
              <div class="member-info">
                <h4>
                  Bapak Rudi Hartono
                </h4>
                <span>Bendahara Desa</span>
                <div class="social">
                  <a href=""><i class="bi bi-facebook"></i></a>
                  <a href=""><i class="bi bi-instagram"></i></a>
                  <a href=""><i class="bi bi-envelope"></i></a>
                </div>
              </div>
            </div>
          </div><!-- End Team Member -->

        </div>

      </div>

    </section><!-- /Team Section -->

        <!-- Contact Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Kontak</h2>
        <p>Hubungi Kami untuk Informasi dan Layanan Desa</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">
          <div class="col-lg-6 ">
            <div class="row gy-4">

              <div class="col-lg-12">
                <div class="info-item d-flex flex-column justify-content-center align-items-center" data-aos="fade-up" data-aos-delay="200">
                  <i class="bi bi-geo-alt"></i>
                  <h3>Alamat</h3>
                  <p>Jl. Raya Desa Maju No. 1, Kecamatan Sukamaju, Kabupaten Majuberjaya</p>
                </div>
              </div><!-- End Info Item -->

              <div class="col-md-6">
                <div class="info-item d-flex flex-column justify-content-center align-items-center" data-aos="fade-up" data-aos-delay="300">
                  <i class="bi bi-telephone"></i>
                  <h3>Telepon</h3>
                  <p>(021) 123-4567</p>
                </div>
              </div><!-- End Info Item -->

              <div class="col-md-6">
                <div class="info-item d-flex flex-column justify-content-center align-items-center" data-aos="fade-up" data-aos-delay="400">
                  <i class="bi bi-envelope"></i>
                  <h3>Email</h3>
                  <p>info@desamaju.go.id</p>
                </div>
              </div><!-- End Info Item -->

            </div>
          </div>

          <div class="col-lg-6">
            <form action="forms/contact.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="500">
              <div class="row gy-4">

                <div class="col-md-6">
                  <input type="text" name="name" class="form-control" placeholder="Nama Anda" required="">
                </div>

                <div class="col-md-6 ">
                  <input type="email" class="form-control" name="email" placeholder="Email Anda" required="">
                </div>

                <div class="col-md-12">
                  <input type="text" class="form-control" name="subject" placeholder="Subjek" required="">
                </div>

                <div class="col-md-12">
                  <textarea class="form-control" name="message" rows="4" placeholder="Pesan" required=""></textarea>
                </div>

                <div class="col-md-12 text-center">
                  <div class="loading">Memuat</div>
                  <div class="error-message">Terjadi kesalahan. Silakan coba lagi.</div>
                  <div class="sent-message">Pesan Anda telah dikirim. Terima kasih!</div>

                  <button type="submit">Kirim Pesan</button>
                </div>

              </div>
            </form>
          </div><!-- End Contact Form -->

        </div>

      </div>

    </section><!-- /Contact Section -->

  </main>

    <footer id="footer" class="footer dark-background">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.php" class="logo d-flex align-items-center">
            <span class="sitename">Desa Maju</span>
          </a>
          <div class="footer-contact pt-3">
            <p>Jl. Raya Desa Maju No. 1</p>
            <p>Kecamatan Sukamaju, Kabupaten Majuberjaya</p>
            <p class="mt-3"><strong>Telepon:</strong> <span>(021) 123-4567</span></p>
            <p><strong>Email:</strong> <span>info@desamaju.go.id</span></p>
          </div>
          <div class="social-links d-flex mt-4">
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-envelope"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Tautan Berguna</h4>
          <ul>
            <li><i class="bi bi-chevron-right"></i> <a href="#hero">Beranda</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#about">Tentang Desa</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#stats">Statistik Warga</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#services">Layanan</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#contact">Kontak</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Layanan Kami</h4>
          <ul>
            <li><i class="bi bi-chevron-right"></i> <a href="#services">Pendidikan</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#services">Kesehatan</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#services">Pengembangan Ekonomi</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#services-2">Bantuan Sosial</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#services-2">Lingkungan</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-12 footer-newsletter">
          <h4>Berita Desa</h4>
          <p>Berlangganan berita desa dan dapatkan informasi terbaru tentang program dan kegiatan Desa Maju!</p>
          <form action="forms/newsletter.php" method="post" class="php-email-form">
            <div class="newsletter-form"><input type="email" name="email" placeholder="Email Anda"><input type="submit" value="Berlangganan"></div>
            <div class="loading">Memuat</div>
            <div class="error-message">Terjadi kesalahan. Silakan coba lagi.</div>
            <div class="sent-message">Permintaan berlangganan Anda telah dikirim. Terima kasih!</div>
          </form>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Hak Cipta</span> <strong class="px-1 sitename">Desa Maju</strong> <span>Semua Hak Dilindungi</span></p>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you've purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
        Dibuat untuk <a href="https://bootstrapmade.com/">BootstrapMade</a> dan disesuaikan untuk Desa Maju
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>
  

</body>


</html>
