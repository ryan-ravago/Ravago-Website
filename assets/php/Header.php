<?php
// Get the current page's name
$current_page = basename($_SERVER['PHP_SELF']); // This will return the current page's filename

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="./assets/img/RERI.ico">
    <link rel="stylesheet" href="./assets/libs/bootstrap.min.css" />
    <link rel="stylesheet" href="./assets/libs/bootstrap-icons-1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="./assets/css/style.css" />
    <link href="./assets/libs/aos.css" rel="stylesheet">
    <link href="./assets/libs/splide.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>Crane Rental Philippines | RAVAGO Equipments</title>
</head>

<body>
    <div id="overlay" style="z-index:999;position:fixed;background:black;opacity:0.5;height:100vh;width:100%;display:none;"></div>
    <button id="scrollToTopBtn" class="scroll-to-top-btn" style="padding: 12px 10px;">
        <i class='bx bx-up-arrow-alt fs-1 fw-bolder text-center d-block'></i>
    </button>

    <!-- <div style="position:fixed;bottom:20px;left:20px;z-index:9999;">
        <div class="d-flex justify-content-center align-items-center rounded-circle shadow" data-bs-toggle="modal" data-bs-target="#privacy-notice-modal" style="background:#fecb00;width:50px;height:50px;cursor:pointer">
            <i class="bi bi-person-lock fs-2 fw-bold"></i>
        </div>
    </div> -->

    <!-- Modal -->
    <div class="modal fade" id="img-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered mx-auto" style="max-width:max-content;width:100%;">
            <div class="modal-content rounded-0">
                <div class="modal-body p-0">
                    <img src="" class="modal-pic object-fit-contain img-fluid" id="modal-image" alt="Modal image" style="max-height: 640px;">
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="cert-img-modal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-0">
                <div class="modal-body p-0">
                    <img src="" class="cert-modal-pic object-fit-contain" id="cert-modal-image" alt="Modal image" style="max-height: 640px;">
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal" id="img-slider-modal">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content rounded-0">
                <div class="modal-body p-0">
                    <div id="carouselExampleCaptions" class="carousel slide">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                        </div>
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="./assets/img/mmexport1727219736007.jpg" class="slide-img" alt="...">
                                <div class="carousel-caption d-none d-md-block">
                                    <h5>First slide label</h5>
                                    <p>Some representative placeholder content for the first slide.</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img src="./assets/img/JMU Tank 2.jpg" class="slide-img" alt="...">
                                <div class="carousel-caption d-none d-md-block">
                                    <h5>Second slide label</h5>
                                    <p>Some representative placeholder content for the second slide.</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img src="./assets/img/Image_20230120120343.jpg" class="slide-img" alt="...">
                                <div class="carousel-caption d-none d-md-block">
                                    <h5>Third slide label</h5>
                                    <p>Some representative placeholder content for the third slide.</p>
                                </div>
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <header class="<?= $current_page == 'index.php' ? 'not-scrolled' : 'not-scrolled-not-home' ?>">
        <a href="index.php" class="logo d-block">
            <img src="./assets/img/Logo-Ravago.png" alt="log image" id="logo-light">
            <img src="./assets/img/Logo-Ravago black.png" alt="log image" id="logo-dark" class="d-none">
        </a>
        <input type="checkbox" id="nav_check" hidden>
        <nav class="" style="font-size: 16px;">
            <ul>
                <li>
                    <a href="index.php" class="<?= $current_page == 'index.php' ? 'active fw-semibold' : '' ?>">Home</a>
                </li>
                <li>
                    <a href="about.php" class="<?= $current_page == 'about.php' ? 'active fw-semibold' : '' ?>">About</a>
                </li>
                <li>
                    <a href="certifications.php" class="<?= $current_page == 'certifications.php' ? 'active fw-semibold' : '' ?>">Certifications</a>
                </li>
                <li>
                    <a href="projects.php" class="<?= $current_page == 'projects.php' ? 'active fw-semibold' : '' ?>">Projects</a>
                </li>
                <li>
                    <a href="services.php" class="<?= $current_page == 'services.php' ? 'active fw-semibold' : '' ?>">Services</a>
                </li>
                <li>
                    <a href="contact.php" class="<?= $current_page == 'contact.php' ? 'active fw-semibold' : '' ?>">Contact</a>
                </li>
            </ul>
        </nav>
        <label for="nav_check" class="hamburger">
            <div></div>
            <div></div>
            <div></div>
        </label>
    </header>