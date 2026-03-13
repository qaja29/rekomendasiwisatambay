<?= $this->extend('temp_user/header'); ?>
<?= $this->section('main'); ?>
<!-- Contact us-->
<!-- <section class="section section-wrap bg-gray-lighter novi-background bg-cover">
  <div class="section-wrap-inner">
    <div class="container container-bigger">
      <div class="row row-fix row-50">
        <div class="col-lg-8 col-xl-7">
          <div class="section-wrap-content section-lg">
            <h3>INFO Dan Pengumuman</h3>
            <hr class="divider divider-left divider-secondary">
            <p class="big">Kamu Dapat Memperoleh informasi melalui papan informasi ini atau bisa melalui kontak dibawah</p> -->
<!-- RD Mailform-->
<!-- </div>
        </div>
      </div>
    </div>
    <div class="section-wrap-aside mt-3"> -->
<!-- RD Google Map-->
<!-- <img src="<.?= base_url('gambar/home5.jpg'); ?>" alt="">
    </div>
  </div>
</section> -->
<section class="section section-lg bg-default">
  <div class="container container-bigger">
    <div class="row row-50 justify-content-md-center align-items-lg-center justify-content-xl-between flex-lg-row-reverse">
      <div class="col-md-10 col-lg-6 col-xl-5">
        <h3>INFO Dan Pengumuman</h3>
        <div class="divider divider-decorate"></div>
        <?php
        $no = 1;
        foreach ($info as $inf): ?>
          <?php if (empty($inf)): ?>
            <p class="heading-5">1. Judul</p>
            <p class="text-spacing-sm">belum ada isi pengumuman</p>
          <?php else: ?>
            <p class="heading-5"><?= $no . '.'; ?> <?= $inf['judul']; ?></p>
            <p class="text-spacing-sm"><?= $inf['keterangan']; ?></p>
            <?php if (!empty($inf['file'])): ?>
              <a href="<?= base_url('/pengumuman/' . $inf['file']); ?>" target="_blank">File</a>
            <?php endif ?>
          <?php endif ?>
        <?php endforeach ?>
      </div>
      <div class="col-md-10 col-lg-6"><img src="<?= base_url('gambar/home5.jpg'); ?>" alt="" width="720" height="459" />
      </div>
    </div>
  </div>
</section>
<!-- Contact info-->
<section class="section section-lg bg-default text-center">
  <div class="container container-wide">
    <div class="row row-fix row-50 row-custom-bordered">
      <div class="col-sm-6 col-lg-3">
        <!-- Box minimal-->
        <article class="box-simple">
          <div class="box-simple-icon novi-icon mdi mdi-map-marker"></div>
          <h6>Address</h6>
          <div class="box-simple-text"><a href="#">Danga, Kec. Aesesa, Kabupaten Nagekeo, Nusa Tenggara Timur, Indonesia </a></div>
        </article>
      </div>
      <div class="col-sm-6 col-lg-3">
        <!-- Box simple-->
        <article class="box-simple">
          <div class="box-simple-icon novi-icon mdi mdi-phone"></div>
          <h6>phones</h6>
          <div class="box-simple-text">
            <ul class="list-comma list-0">
              <li><a href="tel:#">0811-0000-0000</a></li>
            </ul>
          </div>
        </article>
      </div>
      <div class="col-sm-6 col-lg-3">
        <!-- Box simple-->
        <article class="box-simple">
          <div class="box-simple-icon novi-icon mdi mdi-email-open"></div>
          <h6>e-mail</h6>
          <div class="box-simple-text">
            <ul class="list-comma list-0">
              <li><a href="mailto:#"> info@pariwisata.nagekeokab.go.id</a></li>
            </ul>
          </div>
        </article>
      </div>
      <!-- <div class="col-sm-6 col-lg-3">
        <!-- Box simple--
        <article class="box-simple">
          <div class="box-simple-icon novi-icon mdi mdi-calendar-clock"></div>
          <h6>opening hours</h6>
          <div class="box-simple-text">
            <ul class="list-0">
              <li>Mon–Fri: 9:00 am–6:00 pm</li>
              <li>Sat–Sun: 11:00 am–4:00 pm</li>
            </ul>
          </div>
        </article>
      </div> -->
    </div>
  </div>
</section>
<?= $this->endSection(); ?>