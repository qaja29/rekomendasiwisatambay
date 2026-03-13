<?= $this->extend('temp_user/head'); ?>
<?= $this->section('home'); ?>
<section class="section">
  <div class="swiper-form-wrap">
    <!-- Swiper-->
    <div class="swiper-container swiper-slider swiper-slider_height-1 swiper-align-left swiper-align-left-custom context-dark bg-gray-darker" data-loop="false" data-autoplay="5500" data-simulate-touch="false" data-slide-effect="fade">
      <div class="swiper-wrapper">
        <div class="swiper-slide" data-slide-bg="<?= base_url('gambar/slide1.jpg'); ?>">
          <div class="swiper-slide-caption">
            <div class="container container-bigger swiper-main-section">
              <div class="row row-fix justify-content-sm-center justify-content-md-start">
                <div class="col-md-6 col-lg-5 col-xl-4 col-xxl-5">
                  <h3>Destinasi Menakjubkan</h3>
                  <div class="divider divider-decorate"></div>
                  <p class="text-spacing-sm">
                    Kami menawarkan berbagai rekomendasi untuk berwisata. Beberapa jenis lokasi wisata yang ditawarkan seperti wisata alam, wisata budaya, dan masih banyak lagi.
                  </p>
                  <a class="button button-default-outline button-nina button-sm" href="<?= base_url('/input'); ?>">Cek Rekomendasi</a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-slide" data-slide-bg="<?= base_url('gambar/slide2.jpg'); ?>">
          <div class="swiper-slide-caption">
            <div class="container container-bigger swiper-main-section">
              <div class="row row-fix justify-content-sm-center justify-content-md-start">
                <div class="col-md-6 col-lg-5 col-xl-4 col-xxl-5">
                  <h3>Perjalanan Impian Anda</h3>
                  <div class="divider divider-decorate"></div>
                  <p class="text-spacing-sm">
                    Kami Memberikan rekomendasi wisata sesuai dengan keinginan anda. Anda dapat menentukan lokasi yang anda inginkan berdasarkan kriteria anda.
                  </p>
                  <a class="button button-default-outline button-nina button-sm" href="<?= base_url('/input'); ?>">Cek Rekomendasi</a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-slide" data-slide-bg="<?= base_url('gambar/slide3.jpg'); ?>">
          <div class="swiper-slide-caption">
            <div class="container container-bigger swiper-main-section">
              <div class="row row-fix justify-content-sm-center justify-content-md-start">
                <div class="col-md-6 col-lg-5 col-xl-4 col-xxl-5">
                  <h3>Wawasan Perjalanan yang unik</h3>
                  <div class="divider divider-decorate"></div>
                  <p class="text-spacing-sm">
                    Setiap yang anda berikan menjadi tolak ukur penentuan dan rekomendasi lokasi wisata yang kami berikan.
                  </p>
                  <a class="button button-default-outline button-nina button-sm" href="<?= base_url('/input'); ?>">Cek Rekomendasi</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Swiper controls-->
      <div class="swiper-pagination-wrap">
        <div class="container container-bigger">
          <div class="row">
            <div class="col-sm-12">
              <div class="swiper-pagination"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="container container-bigger form-request-wrap form-request-wrap-modern" style="display: none;" id="rekom">
      <div class="row row-fix justify-content-sm-center justify-content-lg-end">
        <div class="col-lg-6 col-xxl-5">
          <div class="form-request form-request-modern bg-gray-lighter novi-background" style="border: solid rgba(20, 31, 0, 0.4);">
            <div class="row">
              <div class="col-auto mr-auto" style="margin-right: auto;">
                <h4>Tentukan Pilihan Anda</h4>
              </div>
              <div class="col-auto">
                <a id="tutup" class="icon novi-icon icon-md-middle icon-circle icon-secondary-5-filled mdi mdi-close"></a>
              </div>
            </div>
            <!-- RD Mailform-->
            <form class="form-fix" action="<?= base_url('Halaman/hitung'); ?>" method="post">
              <div class="row row-20 row-fix">
                <div class="col-sm-12">
                  <label class="form-label-outside">Jenis Wisata</label>
                  <div class="form-wrap form-wrap-inline">
                    <select class="form-input select-filter" data-placeholder="All" data-minimum-results-for-search="Infinity" name="jenis">
                      <option value="0">Semua</option>
                      <option value="1">Alam</option>
                      <option value="2">Budaya</option>
                      <option value="3">Buatan</option>
                      <option value="3">Sejarah</option>
                      <option value="3">Tirta</option>
                      <option value="3">Religi</option>
                    </select>
                  </div>
                  <div class="form-wrap form-wrap-inline">
                    <label class="form-label-outside">Jenis Wisata</label>
                    <input class="form-input" name="id_cek" value="<?= rand(); ?>" readonly>
                  </div>
                </div>
                <div class="row col-sm-12">
                  <?php foreach ($kriteria as $krit): ?>
                    <div class="col-sm-6">
                      <label class="form-label-outside"><?= $krit['nama_kriteria']; ?></label>
                      <div class="form-wrap form-wrap-inline">
                        <select class="form-input" name="sub_<?= $krit['id_kriteria']; ?>" required>
                          <option value="">-Pilih-</option>
                          <?php foreach ($subkriteria[$krit['id_kriteria']] as $sub): ?>
                            <option value="<?= $sub['id_subkriteria']; ?>"><?= $sub['nama_subkriteria']; ?></option>
                          <?php endforeach ?>
                        </select>
                      </div>
                    </div>
                  <?php endforeach ?>
                </div>
              </div>
              <div class="form-wrap form-button">
                <button class="button button-block button-secondary" type="submit">Cari <span class="box-minimal-icon novi-icon mdi mdi-magnify"></span></button>
              </div>
            </form>
            <a href="<?= base_url('hasil'); ?>">hasil</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- 
<section class="section section-variant-1 bg-default novi-background bg-cover">
  <div class="container container-wide">
    <div class="row row-fix justify-content-xl-end row-30 text-center text-xl-left">
      <div class="col-xl-8">
        <div class="parallax-text-wrap">
          <h3>Jenis Wisata</h3><span class="parallax-text">Nagekeo</span>
        </div>
        <hr class="divider divider-decorate">
      </div>
      <div class="col-xl-3 text-xl-right"><a class="button button-secondary button-nina" href="#">Galeri</a></div>
    </div>
    <div class="row row-50">
      <?php for ($i = 1; $i <= 6; $i++): ?>
        <div class="col-md-6 col-xl-4">
          <article class="event-default-wrap">
            <div class="event-default">
              <figure class="event-default-image"><img src="<?= base_url('gambar/slide2.jpg'); ?>" alt="" width="570" height="370" />
              </figure>
              <div class="event-default-caption"><a class="button button-xs button-secondary button-nina" href="#">Detail</a></div>
            </div>
            <div class="event-default-inner">
              <h5>France, Paris</h5><span class="heading-5"></span>
            </div>
          </article>
        </div>
      <?php endfor ?>
    </div>
  </div>
</section>

<!-- our advantages--
<section class="section section-lg bg-gray-lighter novi-background bg-cover text-center">
  <div class="container container-wide">
    <h3>our services</h3>
    <div class="divider divider-decorate"></div>
    <div class="row row-50 justify-content-sm-center text-left">
      <div class="col-sm-10 col-md-6 col-xl-3">
        <article class="box-minimal box-minimal-border">
          <div class="box-minimal-icon novi-icon mdi mdi-airplane"></div>
          <p class="big box-minimal-title">Air Tickets</p>
          <hr>
          <div class="box-minimal-text text-spacing-sm">At our travel agency, you can book air tickets to any world destination. We also provide online ticket booking via our website in just a couple of steps.</div>
        </article>
      </div>
      <div class="col-sm-10 col-md-6 col-xl-3">
        <article class="box-minimal box-minimal-border">
          <div class="box-minimal-icon novi-icon mdi mdi-map"></div>
          <p class="big box-minimal-title">Voyages & Cruises</p>
          <hr>
          <div class="box-minimal-text text-spacing-sm">Besides regular tours and excursions, we also offer a variety of cruises & sea voyages for different customers looking for awesome experiences.</div>
        </article>
      </div>
      <div class="col-sm-10 col-md-6 col-xl-3">
        <article class="box-minimal box-minimal-border">
          <div class="box-minimal-icon novi-icon mdi mdi-city"></div>
          <p class="big box-minimal-title">Hotel Bookings</p>
          <hr>
          <div class="box-minimal-text text-spacing-sm">We offer a wide selection of hotel ranging from 5-star ones to small properties located worldwide so that you could book a hotel you like.</div>
        </article>
      </div>
      <div class="col-sm-10 col-md-6 col-xl-3">
        <article class="box-minimal box-minimal-border">
          <div class="box-minimal-icon novi-icon mdi mdi-beach"></div>
          <p class="big box-minimal-title">Tailored Summer Tours</p>
          <hr>
          <div class="box-minimal-text text-spacing-sm">Our agency provides varied tours including tailored summer tours for clients who are searching for an exclusive and memorable vacation.</div>
        </article>
      </div>
    </div>
  </div>
</section>

<!-- Tips & tricks--
<section class="section section-lg novi-background bg-cover bg-default text-center">
  <div class="container-wide">
    <div class="row row-50">
      <div class="col-sm-12">
        <h3>Pengumuman</h3>
        <div class="divider divider-decorate"></div>
        <!-- Owl Carousel--
        <div class="owl-carousel owl-carousel-team owl-carousel-inset" data-items="1" data-md-items="2" data-xl-items="3" data-stage-padding="15" data-loop="true" data-margin="30" data-mouse-drag="false" data-dots="true" data-autoplay="true">
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <article class="post-blog"><a class="post-blog-image" href="#"><img src="images/landing-private-airlines-7-570x415.jpg" alt="" width="570" height="415" /></a>
              <div class="post-blog-caption">
                <div class="post-blog-caption-header">
                  <ul class="post-blog-tags">
                    <li><a class="button-tags" href="#">Detail</a></li>
                  </ul>
                  <ul class="post-blog-meta">
                    <li><span>by</span>&nbsp;<a href="#">Wisata Nagekeo</a></li>
                  </ul>
                </div>
                <div class="post-blog-caption-body">
                  <h5><a class="post-blog-title" href="#">Top 10 Hotels to Stay At: Exclusive Rating by Sealine Travel Experts</a></h5>
                </div>
                <div class="post-blog-caption-footer">
                  <time datetime="2019">Feb 27, 2019 at 6:53 pm</time><a class="post-comment" href="#"><span class="icon novi-icon icon-md-middle icon-gray-1 mdi mdi-comment"></span><span>12</span></a>
                </div>
              </div>
            </article>
          <?php endfor ?>
        </div>
      </div>
      <div class="col-12"><a class="button button-secondary button-nina button-offset-lg" href="#">view all blog posts</a></div>
    </div>
  </div>
</section> -->

<section class="section section-lg text-center bg-gray-lighter novi-background bg-cover">
  <div class="container container-bigger">
    <h3>testimonials</h3>
    <div class="divider divider-decorate"></div>
    <!-- Owl Carousel-->
    <div class="owl-carousel owl-layout-1" data-items="1" data-dots="true" data-nav="true" data-stage-padding="0" data-loop="true" data-margin="30" data-mouse-drag="false" data-autoplay="true">
      <article class="quote-boxed">
        <div class="quote-boxed-aside"><img class="quote-boxed-image" src="<?= base_url('gambar/home1.jpg'); ?>" alt="" width="210" height="210" />
        </div>
        <div class="quote-boxed-main">
          <div class="quote-boxed-text">
            <p>Kabupaten Nagekeo membentang antara 8˚26’ 00” LS – 8˚64’ 40” LS dan 121˚6’20” BT – 121˚32’ 00” BT. Dengan batas-batas wilayah geografis yaitu sebelah timur berbatasan dengan Kabupaten Ende, bagian barat dengan Kabupaten Ngada, sebelah utara berbatasan dengan Laut Flores dan sebelah selatan berbatasan dengan Laut Sawu. Untuk akses dari Ibu Kota Provinsi ke Kabupaten Nagekeo hanya dapat dijangkau menggunakan moda Transportasi Udara dan Laut. Secara administrasi pemerintahan wilayah Kabupaten Nagekeo sampai dengan tahun 2015 terbagi dalam 7 Kecamatan dan 97 desa/kelurahan dengan ibu Kota adalah Mbay yang terletak di kecamatan Aesesa. Kondisi Topografi Kabupaten ini sebagian besar merupakan kawasan perbukitan dengan kemiringan 160 s/d 600 yang luasanya mencapai 141.696 Km2 atau 37,16% dari luas wilayah daratan.</p>
          </div>
          <div class="quote-boxed-meta">
            <p class="quote-boxed-cite">Dinas Pariwisata Nagekeo</p>
            <p class="quote-boxed-small"><a href="https://pariwisata.nagekeokab.go.id/">https://pariwisata.nagekeokab.go.id/</a></p>
          </div>
        </div>
      </article>
      <article class="quote-boxed">
        <div class="quote-boxed-aside"><img class="quote-boxed-image" src="<?= base_url('gambar/home2.jpg'); ?>" alt="" width="210" height="210" />
        </div>
        <div class="quote-boxed-main">
          <div class="quote-boxed-text">
            <p>Sebagaimana diketahui bahwa Kabupaten Nagekeo termasuk daerah yang beriklim tropis sehingga perubahan suhu tidak dipengaruhi oleh penggantian musim, tapi ditentukan oleh perbedaan ketinggian dari permukaan laut. Kondisi tersebut merupakan salah satu faktor yang menentukan mata pencaharian penduduk dan jenis tanaman/ternak yang diusahakan dan dipelihara. Secara Topografi luas wilayah yang berada diketinggian mencapai 0-500 m sebesar 72,16 % dan yang berada di ketinggian 501-1000 m sebesar 21,74 % dan 1000 m ke atas sebasar 6,11 %. </p>
          </div>
          <div class="quote-boxed-meta">
            <p class="quote-boxed-cite">Dinas Pariwisata Nagekeo</p>
            <p class="quote-boxed-small"><a href="https://pariwisata.nagekeokab.go.id/">https://pariwisata.nagekeokab.go.id/</a></p>
          </div>
        </div>
      </article>
      <article class="quote-boxed">
        <div class="quote-boxed-aside"><img class="quote-boxed-image" src="<?= base_url('gambar/home3.jpg'); ?>" alt="" width="210" height="210" />
        </div>
        <div class="quote-boxed-main">
          <div class="quote-boxed-text">
            <p>Kabupaten Nagekeo memiliki keberagaman wisata alam, budaya, hingga kuliner yang menggoda. Ramah tamah warga lokal yang membuat wisatawan nyaman dan merasa di kampung halaman juga semakin indah ketika unsur adat istiadat tradisional yang masih autentik dikenalkan. Selain itu, kekayaan flora serta fauna langka nan memesona pun tak kalah seru untuk menambah daftar pengalaman terbaik yang bisa dirasakan saat menjelajahi Indonesia. Semua keindahan ini cuma bisa ditemukan di Kabupaten Nagekeo.</p>
          </div>
          <div class="quote-boxed-meta">
            <p class="quote-boxed-cite">Dinas Pariwisata Nagekeo</p>
            <p class="quote-boxed-small"><a href="https://pariwisata.nagekeokab.go.id/">https://pariwisata.nagekeokab.go.id/</a></p>
          </div>
        </div>
      </article>
    </div>
  </div>
</section>

<section class="section section-md text-center text-md-left bg-gray-700 novi-background bg-cover">
  <div class="container container-wide">
    <div class="row row-fix row-50 justify-content-sm-center">
      <div class="col-xxl-8">
        <div class="box-cta box-cta-inline">
          <div class="box-cta-inner">
            <h3 class="box-cta-title">Selamat Datang Dan selamat Berkunjung</h3>
            <p>Silahkan berkunjung ke lokasi wisata pilihan anda.</p>
          </div>
          <!-- <div class="box-cta-inner"><a class="button button-secondary button-nina" href="#">Book Now</a></div> -->
        </div>
      </div>
    </div>
  </div>
</section>
<script>
  // Titik tujuan (contoh: Kantor Bupati)
  const targetLat = -8.872345;
  const targetLng = 121.132456;

  function getLocation() {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(showDistance, errorLocation);
    } else {
      alert("Browser tidak mendukung geolocation");
    }
  }

  function showDistance(position) {
    const userLat = position.coords.latitude;
    const userLng = position.coords.longitude;

    const jarak = haversine(userLat, userLng, targetLat, targetLng);

    document.getElementById("hasil").innerHTML =
      `Jarak ke tujuan: <b>${jarak.toFixed(2)} km</b>`;
  }

  function errorLocation(error) {
    alert("Gagal mendapatkan lokasi user");
  }

  // Rumus Haversine
  function haversine(lat1, lon1, lat2, lon2) {
    const R = 6371; // radius bumi (km)
    const dLat = toRad(lat2 - lat1);
    const dLon = toRad(lon2 - lon1);

    const a =
      Math.sin(dLat / 2) * Math.sin(dLat / 2) +
      Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) *
      Math.sin(dLon / 2) * Math.sin(dLon / 2);

    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    return R * c;
  }

  function toRad(deg) {
    return deg * Math.PI / 180;
  }
</script>

<?= $this->endSection(); ?>