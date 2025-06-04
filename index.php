<?php
require_once __DIR__ . '/config/mysql.php';
require_once __DIR__ . '/config/helper.php';

$services = $conn->query("SELECT * FROM services where active=1 ORDER BY `sort` ASC");

$about = ['title' => '', 'description' => ''];
$result = $conn->query("SELECT * FROM general_table WHERE `group`='about'");
while ($row = $result->fetch_assoc()) {
    if ($row['code'] == 'title') {
        $about['title'] = $row['name'];
    } elseif ($row['code'] == 'body') {
        $about['description'] = $row['name'];
    }
}

$result = $conn->query("SELECT * FROM general_table WHERE `group`='video'");
$rsvideo = fetch_one_assoc($result);
$video = isset($rsvideo['name']) ? $rsvideo['name'] : '';

?>
<!DOCTYPE html>
<html dir="ltr" lang="en-US">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="author" content="Ayman Fikry">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="description" content="Multi-purpose Business html5 template">
    <title>PT Lestari Lautan Mulia</title>
    <link rel="shortcut icon" href="assets/images/favicon/favicon.ico" type="image/x-icon">
    <link rel="icon" href="assets/images/favicon/favicon.ico" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,700;1,400;1,700&family=Rubik:ital,wght@0,400;0,500;0,700;1,400;1,500;1,700&display=swap"
        rel="stylesheet">
    <link href="assets/css/vendor.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
        .col-5ths {
            flex: 0 0 20%;
            max-width: 20%;
        }

        @media (max-width: 768px) {
            .col-5ths {
                flex: 0 0 33.3333%;
                max-width: 33.3333%;
            }
        }

        @media (max-width: 576px) {
            .col-5ths {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }

        .background-gradient {
            background: linear-gradient(to bottom right, #2e6ec4, #518ff3);
            /* background: linear-gradient(to bottom, #2e6ec4, #a3dfff);
            clip-path: ellipse(150% 100% at 50% 100%); */
        }

        .delivery-card {
            border-radius: 1rem;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            padding: 1.5rem;
            background-color: #2e6ec4;
            position: relative;
        }

        .delivery-img {
            max-width: 100%;
            margin-bottom: 1rem;
            border: solid 6px #fff;
            border-radius: 10px;
        }

        .info-grid .label {
            font-size: 1rem;
            color: #fbfbfb;
        }

        .info-grid .value {
            font-weight: 600;
            font-size: 1.2rem;
            color: #efe554;
        }

        .status-section {
            border-top: 1px solid #eee;
            margin-top: 1rem;
            padding-top: 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .status-section small {
            display: flex;
            align-items: center;
            font-size: 0.85rem;
        }

        .status-section small i {
            margin-right: 5px;
        }

        .btn-status {
            font-weight: 500;
        }
    </style>
</head>

<body>

    <div class="preloader">
        <div class="loader-spinner">
            <div>
                <div></div>
                <div></div>
                <div></div>
                <div></div>
                <div></div>
                <div></div>
                <div></div>
                <div></div>
            </div>
        </div>
    </div>
    <!-- Document Wrapper-->
    <div class="wrapper clearfix" id="wrapperParallax">
        <!-- Start .header-1-->
        <header class="header header-1 header-transparent" id="navbar-spy">
            <nav class="navbar navbar-expand-lg  navbar-bordered navbar-sticky" id="primary-menu">
                <div class="container"><a class="navbar-brand" href="index.html"><img class="logo logo-light"
                            src="assets/images/logo/logo.png" alt="PT LESTARI LAUTAN MULIA Logo">
                        <img class="logo logo-dark" src="assets/images/logo/logo.png"
                            alt="PT LESTARI LAUTAN MULIA Logo"></a>
                    <button class="navbar-toggler collapsed" type="button" data-toggle="collapse"
                        data-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false"
                        aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                    <!--  Collect the nav links, forms, and other content for toggling  -->
                    <div class="collapse navbar-collapse" id="navbarContent">
                        <ul class="navbar-nav ml-auto">
                            <li class="nav-item active"><a class="dropdown-toggle" href="#"
                                    data-toggle="dropdown"><span>Home</span></a>
                            </li>
                            <li class="nav-item"><a href="#about-1"><span>About Us</span></a></li>
                            <li class="nav-item">
                                <a href="#my-services">
                                    <span>services</span>
                                </a>
                            </li>
                            <li class="nav-item"><a href="#fleet-list"><span>Fleet List</span></a></li>
                            <li class="nav-item"><a href="#my-clients"><span>Clients</span></a></li>
                            <li class="nav-item"><a href="#my-contact"><span>contact</span></a></li>
                        </ul>
                        <!-- End .module-container -->
                    </div>
                    <!--  End .navbar-collapse  -->
                </div>
                <!-- End .container-->
            </nav>
        </header>
        <!--
      ============================
      Slider #1 Section
      ============================
      -->
        <section class="slider slider-1" id="slider-1">
            <div class="container-fluid pr-0 pl-0">
                <div class="carousel owl-carousel custom-carousel carousel-navs carousel-dots" data-slide="1"
                    data-slide-rs="1" data-autoplay="false" data-nav="true" data-dots="true" data-space="0"
                    data-loop="true" data-speed="800" data-slider-id="#custom-carousel">
                    <!--  Start .slide-->
                    <div class="slide d-flex align-items-center bg-overlay bg-overlay-dark">
                        <div class="bg-section"><img src="assets/images/sliders/banner2.jpg" alt="Background"></div>
                        <div class="container">
                            <div class="row">
                                <div class="col-12 col-lg-7">
                                    <div class="slide-content">
                                        <p class="slide-subheadline">Flexibile, Improved And accelerated Solutions</p>
                                        <h1 class="slide-headline">Ship Trading</h1>
                                        <p class="slide-desc">Global Ship Trading Solutions — Connecting Buyers &
                                            Sellers for Seamless Vessel Transactions with Trust and Expertise.</p>
                                        <div class="slide-buttons"><a class="btn btn--primary"
                                                href="javascript:void(0)">more about us</a><a class="btn btn--white"
                                                href="javascript:void(0)">our services</a></div>
                                    </div>
                                    <!-- End .slide-content -->
                                </div>
                            </div>
                            <!--  End .row-->
                        </div>
                    </div>
                    <!-- End .slide-->
                    <!--  Start .slide-->
                    <div class="slide d-flex align-items-center bg-overlay bg-overlay-dark">
                        <div class="bg-section"><img src="assets/images/sliders/banner1.jpg" alt="Background"></div>
                        <div class="container">
                            <div class="row">
                                <div class="col-12 col-lg-7">
                                    <div class="slide-content">
                                        <p class="slide-subheadline">Flexibile, Improved And accelerated Solutions</p>
                                        <h2 class="slide-headline">Ship Chartering</h2>
                                        <p class="slide-desc">Reliable Ship Chartering Services — Delivering Efficient
                                            Maritime Transport Tailored to Your Cargo Needs.</p>
                                        <div class="slide-buttons"><a class="btn btn--primary"
                                                href="javascript:void(0)">more about us</a><a class="btn btn--white"
                                                href="javascript:void(0)">our services</a></div>
                                    </div>
                                    <!-- End .slide-content -->
                                </div>
                            </div>
                            <!--  End .row-->
                        </div>
                    </div>
                    <!-- End .slide-->
                    <!--  Start .slide-->
                    <div class="slide d-flex align-items-center bg-overlay bg-overlay-dark">
                        <div class="bg-section"><img src="assets/images/sliders/3.jpg" alt="Background"></div>
                        <div class="container">
                            <div class="row">
                                <div class="col-12 col-lg-7">
                                    <div class="slide-content">
                                        <p class="slide-subheadline">Flexibile, Improved And accelerated Solutions</p>
                                        <h2 class="slide-headline">innovation sea<br>transportation!</h2>
                                        <p class="slide-desc">Representative logistics operator providing full range of
                                            service in the sphere of customs clearance and transportation worldwide.</p>
                                        <div class="slide-buttons"><a class="btn btn--primary"
                                                href="javascript:void(0)">more about us</a><a class="btn btn--white"
                                                href="javascript:void(0)">our services</a></div>
                                    </div>
                                    <!-- End .slide-content -->
                                </div>
                            </div>
                            <!--  End .row-->
                        </div>
                    </div>
                    <!-- End .slide-->
                    <!--  Start .slide-->
                    <div class="slide d-flex align-items-center bg-overlay bg-overlay-dark">
                        <div class="bg-section"><img src="assets/images/sliders/4.jpg" alt="Background"></div>
                        <div class="container">
                            <div class="row">
                                <div class="col-12 col-lg-7">
                                    <div class="slide-content">
                                        <p class="slide-subheadline">Flexibile, Improved And accelerated Solutions</p>
                                        <h2 class="slide-headline">Commercial<br>ship management</h2>
                                        <p class="slide-desc">Expert Commercial Ship Management — Maximizing Vessel
                                            Performance and Profit with Professional Care.</p>
                                        <div class="slide-buttons"><a class="btn btn--primary"
                                                href="javascript:void(0)">more about us</a><a class="btn btn--white"
                                                href="javascript:void(0)">our services</a></div>
                                    </div>
                                    <!-- End .slide-content -->
                                </div>
                            </div>
                            <!--  End .row-->
                        </div>
                    </div>
                    <!-- End .slide-->
                </div>
            </div>
            <!--  End .container-fluid-->
        </section>
        <!--
      ============================
      Services Bar Section
      ============================
      -->
        <section class="services-bar" id="servicesBar">
            <div class="container">
                <div class="row no-gutters">
                    <?php
                    if ($services) {
                        $idx = 0;
                        while ($row = $services->fetch_assoc()) { ?>
                            <div class="col-5ths services-bar-card <?= $idx === 0 ? 'active' : '' ?>">
                                <img src="<?= $row["icon"] ?>" class="mr-2" style="width:67px;height:auto;">
                                <div class="thumb-body">
                                    <p><?= htmlspecialchars($row['text1']) ?></p>
                                    <h3 class="mt-2"> <a href="#"><?= htmlspecialchars($row['name']) ?></a></h3>
                                </div>
                            </div>
                    <?php
                            $idx++;
                        }
                    }
                    ?>
                </div>
                <!-- End .row-->
            </div>
            <!-- End .container-->
        </section>
        <!--
      ============================
      About #1 Section
      ============================
      -->
        <section class="about pt-70" id="about-1">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-lg-5">
                        <div class="about-img about-img-left">
                            <div class="about-img-warp bg-overlay">
                                <div class="bg-section"><img src="assets/images/about/main.png" alt="about Image"></div>
                            </div>

                        </div>
                    </div>
                    <div class="col-12 col-lg-7">
                        <div class="heading heading-3">
                            <p class="heading-subtitle">Providing Full Services Ship Management.</p>
                            <h2 class="heading-title"><?= $about['title'] ?></h2>
                        </div>
                        <div class="about-block">
                            <div class="row">
                                <div class="col-12 col-lg-12">
                                    <div class="block-left">
                                        <?= $about['description'] ?>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="signature-block">
                            <div class="signature-body">
                                <h6>Capt. Mus Mulyadi SE.MMar</h6>
                                <p>founder</p>
                            </div><img src="assets/images/signature/1.png" alt="signature">
                        </div>
                    </div>
                    <!-- End .col-lg-6-->
                </div>
                <!-- End .row-->
            </div>
            <!-- End .container-->
        </section>

        <!--
      ============================
      Features #1 Section
      ============================
      -->
        <section class="features bg-gray" id="features-1">
            <div class="container">
                <div class="heading heading-4">
                    <div class="row">
                        <div class="col-12 col-lg-6">
                            <p class="heading-subtitle">Safe & Reliable Ship Management Solutions! </p>
                            <h2 class="heading-title">Managing Commercial Ship For World’s Multinational Companies.</h2>
                        </div>
                        <div class="col-12 col-lg-6">
                            <p class="heading-desc">Our global logistics expertise, advanced supply chain technology &
                                customized logistics solutions will help you analyze, develop and implement successful
                                supply chain management strategies from end-to-end.</p>
                            <div class="actions-container">
                                <div class="employee-info">
                                    <div class="employee-img"> <img src="assets/images/testimonial/5.jpg" alt="image">
                                    </div>
                                    <div class="employee-body">
                                        <h6>llmoffshore@llm-offshore.com</h6>
                                        <p>Sales Representative</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End .col-lg-6-->
                </div>
                <!-- End .row-->

            </div>
            <!-- End .container-->
        </section>
        <!--
      ============================
      CTA #3 Section
      ============================
      -->
        <section class="cta cta-3 bg-theme" id="cta-3">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-lg-5">
                        <div class="heading heading-2 heading-light">
                            <p class="heading-subtitle">Directions, That Matter!</p>
                            <h2 class="heading-title">Digital Freight That Saves Your Time!</h2>
                        </div>
                    </div>
                    <!--End .col-lg-5-->
                    <div class="col-12 col-lg-6 offset-lg-1">
                        <div class="prief-set">
                            <p>We pride ourselves on providing the best transport and shipping services available
                                allover the world. Our skilled personnel, utilising communications, tracking and
                                processing software, combined with decades of experience! Through integrated supply
                                chain solutions, Equita drives sustainable competitive advantages to some of Australia's
                                largest companies.</p>
                        </div>
                    </div>
                    <!--End .col-lg-6-->
                </div>
                <!-- End .row-->
                <div class="action-panels">
                    <div class="row no-gutters">
                        <div class="col-12 col-lg-12">
                            <div class="action-panel">
                                <div class="video video-2 bg-overlay bg-overlay-dark" id="video1">
                                    <div class="bg-section"><img src="assets/images/video/5.jpg" alt="background"></div>
                                    <div class="player"><a class="popup-video"
                                            href="<?= $video ?>">
                                            <i class="fas fa-play"></i></a></div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- End .row-->
            </div>
            <!-- End .container-->
        </section>
        <!--
      ============================
      Cases & Clients #1 Section
      ============================
      -->
        <section class="cases-clients bg-parllax" id="my-services">
            <div class="cases-standard">
                <div class="container">
                    <div class="heading text-center">
                        <h2 class="heading-title">Our Services</h2>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="carousel owl-carousel carousel-navs carousel-dots" data-slide="3"
                                data-slide-rs="1" data-autoplay="true" data-nav="true" data-dots="false" data-space="30"
                                data-loop="true" data-speed="3000">
                                <?php
                                $services = $conn->query("SELECT * FROM services where active=1 ORDER BY `sort` ASC");
                                if ($services) {
                                    $idx = 0;
                                    while ($service = $services->fetch_assoc()) { ?>
                                        <div class="case-item">
                                            <div class="case-item-warp">
                                                <div class="case-img">
                                                    <img src="<?= $service['image'] ?>" alt="<?= $service['name'] ?>">
                                                </div>
                                                <div class="case-content">
                                                    <div class="case-title">
                                                        <h4><a href="#"><?= htmlspecialchars($service['name']) ?></a></h4>
                                                    </div>
                                                    <div class="case-desc">
                                                        <p><?= $service['text2'] ?></p>
                                                    </div>
                                                    <div class="case-more">
                                                        <a href="#"><i class="icon-arrow-right"></i>
                                                            More</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                <?php $idx++;
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <!-- End .row-->
                </div>
            </div>
        </section>
        <section class="services" id="fleet-list" style="background-color: #efe5542b;">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-6 offset-lg-3">
                        <div class="heading text--center">
                            <h2 class="heading-title">Company Fleet List</h2>
                        </div>
                    </div>
                    <!-- End .col-lg-6-->
                </div>
                <!-- End .row-->
                <div class="row">
                    <div class=" col-12 col-md-6 col-lg-6">
                        <div class="service-panel mb-0">
                            <div class="container py-3">
                                <div class="row justify-content-center">
                                    <div class="col-12">
                                        <div class="delivery-card background-gradient">
                                            <img src="assets/images/fleet/eswatini.png" class="delivery-img">
                                            <h5 class="font-weight-bold text-center" style="color: #fff;">ASD GLOUCESTER</h5>
                                            <div class="row info-grid mt-3">
                                                <div class="col-4">
                                                    <div class="label">Ship Name</div>
                                                    <div class="value">ASD GLOUCESTER</div>
                                                </div>
                                                <div class="col-4 text-center">
                                                    <div class="label">Flag</div>
                                                    <div class="value">Eswatini</div>
                                                </div>
                                                <div class="col-4 text-right">
                                                    <div class="label">Class</div>
                                                    <div class="value">Dakkar</div>
                                                </div>
                                                <div class="col-4 mt-3">
                                                    <div class="label">Ship Type</div>
                                                    <div class="value">Harbour Tug</div>
                                                </div>
                                                <div class="col-4 mt-3 text-center">
                                                    <div class="label">Build</div>
                                                    <div class="value">Rebuild 2018</div>
                                                </div>
                                                <div class="col-4 mt-3 text-right">
                                                    <div class="label">Bollar Pull</div>
                                                    <div class="value">55 Ton</div>
                                                </div>
                                                <div class="col-6 mt-3">
                                                    <div class="label">GT/NT</div>
                                                    <div class="value">473/142 Ton</div>
                                                </div>

                                                <div class="col-6 mt-3 text-right">
                                                    <div class="label">Hours Power</div>
                                                    <div class="value">2 x 2100 Hp</div>
                                                </div>
                                            </div>
                                            <!-- <div class="status-section">
                                        <button class="btn btn-outline-dark btn-sm btn-status">View Status</button>
                                        <small><i class="fa fa-truck"></i> Your delivery is on its way!</small>
                                      </div> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class=" col-12 col-md-6 col-lg-6">
                        <div class="service-panel mb-0">
                            <div class="container py-3">
                                <div class="row justify-content-center">
                                    <div class="col-12">
                                        <div class="delivery-card background-gradient">
                                            <img src="assets/images/fleet/denison.png" class="delivery-img">
                                            <h5 class="font-weight-bold text-center" style="color: #fff;">ASD DENISON</h5>
                                            <div class="row info-grid mt-3">
                                                <div class="col-4">
                                                    <div class="label">Ship Name</div>
                                                    <div class="value">ASD DENISON</div>
                                                </div>
                                                <div class="col-4 text-center">
                                                    <div class="label">Flag</div>
                                                    <div class="value">Eswatini</div>
                                                </div>
                                                <div class="col-4 text-right">
                                                    <div class="label">Class</div>
                                                    <div class="value">Dakkar</div>
                                                </div>
                                                <div class="col-4 mt-3">
                                                    <div class="label">Ship Type</div>
                                                    <div class="value">Harbour Tug</div>
                                                </div>
                                                <div class="col-4 mt-3 text-center">
                                                    <div class="label">Build</div>
                                                    <div class="value">Rebuild 2018</div>
                                                </div>
                                                <div class="col-4 mt-3 text-right">
                                                    <div class="label">Bollar Pull</div>
                                                    <div class="value">55 Ton</div>
                                                </div>
                                                <div class="col-6 mt-3">
                                                    <div class="label">GT/NT</div>
                                                    <div class="value">473/142 Ton</div>
                                                </div>

                                                <div class="col-6 mt-3 text-right">
                                                    <div class="label">Hours Power</div>
                                                    <div class="value">2 x 2100 Hp</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class=" col-12 col-md-6 col-lg-6">
                        <div class="service-panel mb-0">
                            <div class="container py-3">
                                <div class="row justify-content-center">
                                    <div class="col-12">
                                        <div class="delivery-card background-gradient">
                                            <img src="assets/images/fleet/eswatini.png" class="delivery-img">
                                            <h5 class="font-weight-bold text-center" style="color: #fff;">ASD GLOUCESTER</h5>
                                            <div class="row info-grid mt-3">
                                                <div class="col-4">
                                                    <div class="label">Ship Name</div>
                                                    <div class="value">ASD GLOUCESTER</div>
                                                </div>
                                                <div class="col-4 text-center">
                                                    <div class="label">Flag</div>
                                                    <div class="value">Eswatini</div>
                                                </div>
                                                <div class="col-4 text-right">
                                                    <div class="label">Class</div>
                                                    <div class="value">Dakkar</div>
                                                </div>
                                                <div class="col-4 mt-3">
                                                    <div class="label">Ship Type</div>
                                                    <div class="value">Harbour Tug</div>
                                                </div>
                                                <div class="col-4 mt-3 text-center">
                                                    <div class="label">Build</div>
                                                    <div class="value">Rebuild 2018</div>
                                                </div>
                                                <div class="col-4 mt-3 text-right">
                                                    <div class="label">Bollar Pull</div>
                                                    <div class="value">55 Ton</div>
                                                </div>
                                                <div class="col-6 mt-3">
                                                    <div class="label">GT/NT</div>
                                                    <div class="value">473/142 Ton</div>
                                                </div>

                                                <div class="col-6 mt-3 text-right">
                                                    <div class="label">Hours Power</div>
                                                    <div class="value">2 x 2100 Hp</div>
                                                </div>
                                            </div>
                                            <!-- <div class="status-section">
                                        <button class="btn btn-outline-dark btn-sm btn-status">View Status</button>
                                        <small><i class="fa fa-truck"></i> Your delivery is on its way!</small>
                                      </div> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class=" col-12 col-md-6 col-lg-6">
                        <div class="service-panel mb-0">
                            <div class="container py-3">
                                <div class="row justify-content-center">
                                    <div class="col-12">
                                        <div class="delivery-card background-gradient">
                                            <img src="assets/images/fleet/eswatini.png" class="delivery-img">
                                            <h5 class="font-weight-bold text-center" style="color: #fff;">ASD GLOUCESTER</h5>
                                            <div class="row info-grid mt-3">
                                                <div class="col-4">
                                                    <div class="label">Ship Name</div>
                                                    <div class="value">ASD GLOUCESTER</div>
                                                </div>
                                                <div class="col-4 text-center">
                                                    <div class="label">Flag</div>
                                                    <div class="value">Eswatini</div>
                                                </div>
                                                <div class="col-4 text-right">
                                                    <div class="label">Class</div>
                                                    <div class="value">Dakkar</div>
                                                </div>
                                                <div class="col-4 mt-3">
                                                    <div class="label">Ship Type</div>
                                                    <div class="value">Harbour Tug</div>
                                                </div>
                                                <div class="col-4 mt-3 text-center">
                                                    <div class="label">Build</div>
                                                    <div class="value">Rebuild 2018</div>
                                                </div>
                                                <div class="col-4 mt-3 text-right">
                                                    <div class="label">Bollar Pull</div>
                                                    <div class="value">55 Ton</div>
                                                </div>
                                                <div class="col-6 mt-3">
                                                    <div class="label">GT/NT</div>
                                                    <div class="value">473/142 Ton</div>
                                                </div>

                                                <div class="col-6 mt-3 text-right">
                                                    <div class="label">Hours Power</div>
                                                    <div class="value">2 x 2100 Hp</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
                <!-- End .row-->
            </div>
            <!-- End .container-->
        </section>
        <section class="cases-clients2 bg-parllax" id="my-clients">
            <div class="clients clients-carousel clients-1 pt-0">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-lg-8 offset-lg-2">
                            <div class="heading heading-5 text-center">
                                <p class="heading-subtitle">join us today</p>
                                <h2 class="heading-title">our partners</h2>
                                <p class="heading-desc">Our skilled personnel, utilising the latest communications,
                                    tracking and processing
                                    software, combined with decades of experience! Through integrated supply chain
                                    solutions, Equita drives
                                    sustainable competitive advantages to some of Australia's largest companies.</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="carousel owl-carousel" data-slide="6" data-slide-rs="2" data-autoplay="true"
                                data-nav="false" data-dots="false" data-space="0" data-loop="true" data-speed="3000">
                                <div class="client"><img src="assets/images/clients/titan.png" alt="client"></div>
                                <div class="client"><img src="assets/images/clients/silkargo.png" alt="client"></div>
                                <div class="client"><img src="assets/images/clients/himpen.png" alt="client"></div>
                                <div class="client"><img src="assets/images/clients/wiratama.png" alt="client"></div>
                                <div class="client"><img src="assets/images/clients/samugara.png" alt="client"></div>
                                <div class="client"><img src="assets/images/clients/surya.png" alt="client"></div>
                                <div class="client"><img src="assets/images/clients/wadahsuci.png" alt="client"></div>
                                <div class="client"><img src="assets/images/clients/semenpadang.png" alt="client"></div>
                            </div>
                        </div>
                    </div>
                    <!-- End .row-->
                </div>
                <!-- End .container-->
            </div>
        </section>
        <!--
      ============================
      Google Maps Section
      ============================
      -->
        <section class="map map-3" id="map-1">
            <iframe class="map-gray map-gray"
                src="https://maps.google.com/maps?q=Kota+Harapan+Indah+commercial+Asera&t=m&z=13&output=embed"
                width="600" height="450" style="border:0"> </iframe>
            <div class="container">
                <div class="row">
                    <div class="col-12 col-lg-4">
                        <div class="accordion accordion-4" id="accordion01">
                            <h4 class="panel">Locations</h4>
                            <div class="card">
                                <div class="card-heading"><a class="card-link collapsed" data-toggle="collapse"
                                        data-parent="#accordion01" href="#collapse01-1">Office</a></div>
                                <div class="collapse show" id="collapse01-1" data-parent="#accordion01">
                                    <div class="card-body">
                                        <ul class="list-unstyled info">
                                            <li><span class="fas fa-map-marker-alt"></span>
                                                <a href="javascript:void(0)">
                                                    Ruko Asera - Harapan Indah Unit 1.W26 No.7<br>
                                                    Kelurahan Pusaka Rakyat <br>
                                                    Kecamatan Tarumajaya<br>
                                                    Kabupaten Bekasi Jawa Barat 17214</a>
                                            </li>
                                            <li>
                                                <span class="fas fa-envelope"></span>
                                                <a href="mailto:llmoffshore@llm-offshore.com">
                                                    <span class="__cf_email__"
                                                        data-cfemail="a1e4d0d4c8d5c0e196ced3cecec78fc2cecc">llmoffshore@llm-offshore.com</span></a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- End .row-->
            </div>
            <!-- End .container-->
        </section>
        <section class="contact-info" id="my-contact">
            <div class="container">
                <div class="heading heading-5 text-center">
                    <h2 class="heading-title">Our contact</h2>
                    <p class="heading-desc">You can contact us by filling out the form below or directly via WhatsApp
                        and Email listed.</p>
                </div>
                <div class="row">
                    <div class="col-12 col-lg-4">
                        <div class="row">
                            <div class="col-12 col-sm-6 col-lg-12">
                                <div class="opening-hours">
                                    <h6>opening hours</h6>
                                    <ul class="list-unstyled">
                                        <li> <span>Monday-friday</span><span>10:00 - 18:00</span></li>
                                        <li> <span>saturday</span><span>closed</span></li>
                                        <li> <span>sunday</span><span>closed</span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-8">
                        <form class="contactForm" method="post" action="assets/php/contact.php">
                            <div class="row">
                                <div class="col-12 col-lg-4">
                                    <input class="form-control" type="text" name="contact-name" placeholder="name"
                                        required="">
                                </div>
                                <div class="col-12 col-lg-4">
                                    <input class="form-control" type="text" name="contact-email" placeholder="email"
                                        required="">
                                </div>
                                <div class="col-12 col-lg-4">
                                    <input class="form-control" type="text" name="contact-website" placeholder="website"
                                        required="">
                                </div>
                                <div class="col-12">
                                    <textarea class="form-control" name="contact-message" cols="30" rows="2"
                                        placeholder="message" required=""></textarea>
                                </div>
                                <div class="col-12">
                                    <input class="btn btn--primary" type="submit" value="Submit">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- End .row-->
            </div>
            <!-- End .container-->
        </section>
        <!--
      ============================
      Footer #1
      ============================
      -->
        <footer class="footer footer-1">
            <!--  End .footer-center-->
            <div class="footer-bottom">
                <div class="row">
                    <div class="col-md-12 col-md-12 text--center footer-copyright">
                        <div class="copyright"><span>COPYRIGHT 2025 ©| PT Lestari Lautan Mulia</div>
                    </div>
                </div>
                <!--  End .row-->
            </div>
            <!--  End .footer-bottom-->
        </footer>
        <div class="backtop" id="back-to-top"><i class="fas fa-chevron-up"></i></div>
    </div>
    <!--  Footer Scripts==
    -->

    <script src="assets/js/vendor/jquery-3.4.1.min.js"></script>
    <script src="assets/js/vendor.min.js"></script>
    <script src="assets/js/functions.js"></script>
</body>

</html>