<?= $this->extend('temp_user/header'); ?>
<?= $this->section('main'); ?>
<?= $this->include('Modal_user/detail_galeri'); ?>
<!-- Base typography-->
<!-- Projects-->
<style>
  .img-wrapper {
    width: 100%;
    height: 250px;
    overflow: hidden;
    display: block;
  }

  .img-wrapper img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover;
    display: block;
  }
</style>
<section class="section section-lg bg-gray-lighter text-center novi-background bg-cover">
  <div class="container container-wide">
    <div class="row row-fix row-50 justify-content-md-center">
      <div class="col-sm-12 col-md-10 col-lg-8 col-xl-7 col-xxl-6">
        <h3>Destinations</h3>
        <div class="divider divider-decorate"></div>
        <p>
          <?php echo $lokasi['nama_lokasi']; ?>
        </p>
      </div>
    </div>
    <div class="row row-50" data-lightgallery="group">
      <?php foreach ($galeri as $gal): ?>
        <div class="col-sm-12 col-md-6 col-lg-4">
          <a class="gallery-item titled-gallery-item"
            href="<?= base_url('galeri/' . $gal['nama_gambar']); ?>"
            data-lightbox="galeri"
            data-title="<?= $gal['nama_gambar']; ?>" target="_blank">

            <div class="gallery-item-image">
              <figure class="img-wrapper">
                <img src="<?= base_url('galeri/' . $gal['nama_gambar']); ?>" alt="">
              </figure>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <a href="/galery" class="btn btn-sm btn-primary">Lokasi Lain</a>
</section>
<section class="section section-lg bg-default">
  <!-- section wave-->
  <div class="section-wave">
    <svg x="0px" y="0px" width="1920px" height="45px" viewbox="0 0 1920 45" preserveAspectRatio="none">
      <path d="M1920,0c-82.8,0-108.8,44.4-192,44.4c-78.8,0-116.5-43.7-192-43.7 c-77.1,0-115.9,44.4-192,44.4c-78.2,0-114.6-44.4-192-44.4c-78.4,0-115.3,44.4-192,44.4C883.1,45,841,0.6,768,0.6 C691,0.6,652.8,45,576,45C502.4,45,461.9,0.6,385,0.6C306.5,0.6,267.9,45,191,45C115.1,45,78,0.6,0,0.6V45h1920V0z"></path>
    </svg>
  </div>
</section>
<?= $this->endSection(); ?>