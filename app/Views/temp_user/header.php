<!DOCTYPE html>
<html class="wide wow-animation" lang="en">

<head>
    <!-- Site Title-->
    <title><?= $judul; ?></title>
    <meta name="format-detection" content="telephone=no">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width" />
    <meta charset="utf-8">
    <link rel="icon" href="<?= base_url("/"); ?>logo.svg" type="image/x-icon">
    <!-- Stylesheets -->
    <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Oswald:200,400%7CLato:300,400,300italic,700%7CMontserrat:900">
    <link rel="stylesheet" href="<?= base_url('css/'); ?>bootstrap.css">
    <link rel="stylesheet" href="<?= base_url('css/'); ?>style.css">
    <link rel="stylesheet" href="<?= base_url('css/'); ?>fonts.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>

    <!--[if lt IE 10]>
    <div style="background: #212121; padding: 10px 0; box-shadow: 3px 3px 5px 0 rgba(0,0,0,.3); clear: both; text-align:center; position: relative; z-index:1;"><a href="http://windows.microsoft.com/en-US/internet-explorer/"><img src="images/ie8-panel/warning_bar_0000_us.jpg" border="0" height="42" width="820" alt="You are using an outdated browser. For a faster, safer browsing experience, upgrade for free today."></a></div>
    <script src="js/html5shiv.min.js"> </script>
		<![endif]-->
</head>

<body>
    <!-- Page preloader-->
    <div class="page-loader">
        <div class="page-loader-body">
            <div class="preloader-wrapper big active">
                <div class="spinner-layer spinner-blue">
                    <div class="circle-clipper left">
                        <div class="circle"> </div>
                    </div>
                    <div class="gap-patch">
                        <div class="circle"> </div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
                <div class="spinner-layer spinner-red">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="gap-patch">
                        <div class="circle"> </div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
                <div class="spinner-layer spinner-yellow">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="gap-patch">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"> </div>
                    </div>
                </div>
                <div class="spinner-layer spinner-green">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="gap-patch">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page-->
    <div class="page">
        <!-- <a class="section section-banner text-center d-none d-xl-block" href="https://www.templatemonster.com/intense-multipurpose-html-template.html" style="background-image: url(images/banner/background-04-1920x60.jpg); background-image: -webkit-image-set( url(images/banner/background-04-1920x60.jpg) 1x, url(images/banner/background-04-3840x120.jpg) 2x )"><img src="images/banner/foreground-04-1600x60.png" srcset="images/banner/foreground-04-1600x60.png 1x, images/banner/foreground-04-3200x120.png 2x" alt="" width="1600" height="310"></a> -->
        <!-- Page Header-->
        <header class="section page-header breadcrumbs-custom-wrap bg-gradient bg-secondary-2 novi-background bg-cover">
            <!-- RD Navbar-->
            <div class="rd-navbar-wrap rd-navbar-default">
                <nav class="rd-navbar" data-layout="rd-navbar-fixed" data-sm-layout="rd-navbar-fixed" data-md-layout="rd-navbar-fixed" data-md-device-layout="rd-navbar-fixed" data-lg-layout="rd-navbar-fullwidth" data-xl-layout="rd-navbar-static" data-lg-device-layout="rd-navbar-fixed" data-xl-device-layout="rd-navbar-static" data-md-stick-up-offset="2px" data-lg-stick-up-offset="2px" data-stick-up="true" data-sm-stick-up="true" data-md-stick-up="true" data-lg-stick-up="true" data-xl-stick-up="true">
                    <div class="rd-navbar-inner">
                        <!-- RD Navbar Panel-->
                        <div class="rd-navbar-panel">
                            <!-- RD Navbar Toggle-->
                            <button class="rd-navbar-toggle" data-rd-navbar-toggle=".rd-navbar-nav-wrap"><span></span></button>
                            <!-- RD Navbar Brand-->
                            <div class="rd-navbar-brand"><a class="brand-name" href="<?= base_url('/'); ?>"><img class="logo-default" src="<?= base_url('logo.jpg'); ?>" alt="" width="208" height="46" /><img class="logo-inverse" src="<?= base_url('logo.svg'); ?>" alt="" width="208" height="46" /></a></div>
                        </div>
                        <div class="rd-navbar-aside-right">
                            <div class="rd-navbar-nav-wrap">
                                <!-- RD Navbar Nav-->
                                <ul class="rd-navbar-nav">
                                    <li>
                                        <a href="<?= base_url("/"); ?>">Beranda</a>
                                    </li>
                                    <li <?= ($judul == 'Galery') ? "class='active'" : ""; ?>>
                                        <a href="<?= base_url('galery'); ?>">Galery</a>
                                    </li>
                                    <!-- <li <?= ($judul == 'Tentang') ? "class='active'" : ""; ?>>
                                        <a href="<?= base_url("tentang"); ?>">Tentang</a>
                                    </li> -->
                                    <li <?= ($judul == 'Informasi') ? "class='active'" : ""; ?>>
                                        <a href="<?= base_url('contact'); ?>">Pengumuman</a>
                                    </li>
                                    <li>
                                        <?php if (logged_in()) : ?>
                                            <a href="<?= base_url('admin'); ?>">Kembali</a>
                                        <?php else: ?>
                                            <a href="<?= base_url('admin'); ?>">Login</a>
                                        <?php endif ?>
                                    </li>
                                </ul>
                                <!-- <div class="rd-navbar-aside-right"><a class="button button-sm button-secondary button-nina" href="#">Login</a></div> -->
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
            <!-- Breadcrumbs-->
            <?php
            if ($judul == 'Galery') {
                $gambar = base_url('gambar/galery1.jpg');
            } elseif ($judul == 'Tentang') {
                $gambar = base_url('gambar/about1.jpg');
            } else {
                $gambar = base_url('gambar/contact1.jpg');
            }
            ?>
            <section class="breadcrumbs-custom" style="background: url(&quot;<?= $gambar; ?>&quot;); background-size:cover;">
                <div class="container">
                    <p class="breadcrumbs-custom-subtitle"><?= $sub; ?></p>
                    <p class="heading-1 breadcrumbs-custom-title"><?= $judul; ?></p>
                    <ul class="breadcrumbs-custom-path">
                        <li><a href="<?= base_url("/"); ?>">Landing Page</a></li>
                        <li class="active"><?= $judul; ?></li>
                    </ul>
                </div>
            </section>

        </header>
        <?= $this->renderSection('main'); ?>
        <a class="section section-banner" href="#" style="background-image: url(<?= base_url('logo.jpg'); ?>); background-image: -webkit-image-set( url(<?= base_url('logo.jpg'); ?>) 1x, url(<?= base_url('logo.jpg'); ?>) 2x )"><img src="<?= base_url('logo.jpg'); ?>" srcset="<?= base_url('logo.jpg'); ?> 1x, <?= base_url('logo.jpg'); ?> 2x" alt="" width="1600" height="310"></a>
        <!-- Footer Minimal-->
        <footer class="section page-footer page-footer-minimal novi-background bg-cover text-center bg-gray-darker">
            <div class="container container-wide">
                <div class="row row-fix justify-content-sm-center align-items-md-center row-30">
                    <div class="col-md-10 col-lg-7 col-xl-4 text-xl-left"><a href="index.html"><img class="inverse-logo" src="<?= base_url('logo.svg'); ?>" alt="" width="208" height="46" /></a></div>
                    <div class="col-md-10 col-lg-7 col-xl-4">
                        <p class="right">&#169;&nbsp;<span class="copyright-year"></span> All Rights Reserved. Design&nbsp;by&nbsp;<a href="https://www.templatemonster.com">TemplateMonster</a></p>
                    </div>
                    <div class="col-md-10 col-lg-7 col-xl-4 text-xl-right">
                        <ul class="group-xs group-middle">
                            <li><a class="icon novi-icon icon-md-middle icon-circle icon-secondary-5-filled mdi mdi-facebook" href="#"></a></li>
                            <li><a class="icon novi-icon icon-md-middle icon-circle icon-secondary-5-filled mdi mdi-twitter" href="#"></a></li>
                            <li><a class="icon novi-icon icon-md-middle icon-circle icon-secondary-5-filled mdi mdi-instagram" href="#"></a></li>
                            <li><a class="icon novi-icon icon-md-middle icon-circle icon-secondary-5-filled mdi mdi-google" href="#"></a></li>
                            <li><a class="icon novi-icon icon-md-middle icon-circle icon-secondary-5-filled mdi mdi-linkedin" href="#"></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    <!-- Global Mailform Output-->
    <div class="snackbars" id="form-output-global"> </div>
    <!-- Javascript-->
    <script src="<?= base_url('js/core.min.js') ?>"></script>
    <script src="<?= base_url('js/script.js') ?>"></script>

    <!-- Tambahkan jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- Tambahkan JavaScript DataTables -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        var jq = jQuery.noConflict();
        jq(document).ready(function() {
            jq('#tabel_rank').DataTable({
                responsive: true,
                scrollX: true,
                scrollCollapse: true,
                paging: true,
                autoWidth: false
            });
        });
    </script>
</body>

</html>