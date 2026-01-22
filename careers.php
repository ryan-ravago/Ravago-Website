<?php
header("Location: index.php");
exit;

$serviceHeaders = [
    [
        'title' => "Lifting Machines",
        'img' => "20031833_1451281434951206_6179658025911191355_n.jpg",
    ],
    [
        'title' => "Transport Machines",
        'img' => "SPMT.jpg",
    ],
    [
        'title' => "Access Machines",
        'img' => "3.jpg",
    ],
    [
        'title' => "Others",
        'img' => "CHHS3779 (1).jpeg",
    ],
];

$services = [
    0 => [
        "Crawler Crane",
        "Truck Mounted Crane",
        "Rough Terrain Crane",
        "Forklift",
        "Telehandler",
        "Boom Truck",
    ],
    1 => [
        "Low-Bed Trailer",
        "High-Bed Trailer",
        "Self-Loader Truck",
        "Self-Propelled Trailer",
        "Vessel Deck Trailer",
        "Multi-Axle Modular Trailer",
    ],
    2 => ["Manlift", "Articulated Manlift", "Scissor Lift"],
    3 => ["Backhoe", "Generator Set", "Tower Light", "Goldhofer"],
];

$i = -1;

?>
<?php require_once './assets/php/Header.php' ?>
<main>
    <section class="bg-white">
        <div class="lower-section mx-auto">
            <div class="about-content w-100" data-aos="fade-up" data-aos-duration="800" data-aos-once="true">
                <h2 class="section-text">CAREERS</h2>
                <p class="section-heading">Join Our Team</p>
                <p class="section-body">
                    <!-- We’re all about unlocking potential and embracing diversity. We offer exciting opportunities for individuals who are passionate, innovative, and eager to grow. Whether you're looking to kickstart your career or take it to the next level, there's a place for you here.

                    If you're excited about making an impact and working alongside a team of talented professionals, we want to hear from you! Reach out to us at <span class="fw-bolder">hr.recruitment@ravago.com.ph</span> and tell us how you can contribute to our mission. Let's create something amazing together! -->
                    Join our team of dedicated professionals committed to keeping industries moving. We are continuously looking for skilled individuals who are driven to deliver outstanding customer service.
                </p>
                <a
                    href="mailto:hr.recruitment@ravago.com.ph?subject=Job Application&body=Please find my CV attached."
                    data-aos="fade-up"
                    data-aos-duration="800"
                    data-aos-once="true"
                    data-aos-delay="150"
                    class="text-decoration-none text-dark text-center px-3 py-2 mt-3 fw-bold d-inline-block d-lg-none"
                    style="background-color:#fecb00;font-size:15px;">Send us your resume
                </a>
                <a
                    href="https://mail.google.com/mail/?view=cm&fs=1&to=hr.recruitment@ravago.com.ph&su=Job%20Application&body=Please%20find%20my%20CV%20attached."
                    target="_blank"
                    data-aos="fade-up"
                    data-aos-duration="800"
                    data-aos-once="true"
                    data-aos-delay="150"
                    class="text-decoration-none text-dark text-center px-3 py-2 mt-3 fw-bold d-none d-inline-block d-lg-inline-block"
                    style="background-color:#fecb00;font-size:15px;">Send us your resume
                </a>
            </div>
            <div class="about-img w-100" data-aos="fade-up" data-aos-duration="800" data-aos-once="true" data-aos-delay="300">
                <!-- <p
                    class="position-absolute text-white px-3 py-2 border border-white border-2 rounded-pill roboto-medium modal-pic-trigger"
                    style="cursor:pointer;z-index:20;top:50%;left:50%;transform:translate(-50%,-50%);"
                    src="./assets/img/dji_export_1655861815070.jpg"
                    data-bs-target="#img-modal"
                    data-bs-toggle="modal">
                    View Image
                </p> -->
                <!-- <div class="bg-black position-absolute object-fit-cover w-100 opacity-25" style="z-index:10;height:100%;"></div> -->
                <!-- <img src="./assets/img/mmexport1727219736007.jpg" data-bs-target="#img-slider-modal" data-bs-toggle="modal" class="img-fluid modal-pic-trigger" alt="truck image"> -->
                <img
                    src="./assets/img/careers.jpg"
                    alt="truck image"
                    data-bs-target="#img-modal"
                    data-bs-toggle="modal"
                    class="modal-pic-trigger img-fluid w-100 object-fit-contain mt-xl-0 mt-4" />
            </div>
        </div>
    </section>

    <section class="bg-light">
        <div class="rental-services mx-auto">
            <div
                class="w-100"
                data-aos="fade-up"
                data-aos-duration="800"
                data-aos-once="true">
                <h2 class="section-text">WORK WITH US</h2>
                <p class="section-heading">Current Opportunities</p>
                <!-- <hr class="bg-black border-2 border-secondary" /> -->
                <p class="section-body">
                    We are currently hiring for the following positions. If you are passionate about making a difference in the world of heavy lifting, transportation, and logistics, we encourage you to apply.
                </p>
            </div>

            <!-- CARDS -->
            <div class="row justify-content-center gap-4 mt-4 mt-lg-5" data-aos="fade-up" data-aos-duration="800" data-aos-once="true">
                <div class=" col-lg-4">
                    <div class="card rounded-0 p-sm-3 mx-auto" style="max-width:400px;border:5px solid #fecb00;">
                        <div class="card-body">
                            <h2 class="oswald-medium mb-2">Skilled Positions</h2>

                            <div class="mt-2 mt-sm-4 lh-lg">
                                <p>
                                    <i class="bi bi-square-fill me-1" style="color:#fecb00;"></i>
                                    <span>Crane Operators</span>
                                </p>
                                <p>
                                    <i class=" bi bi-square-fill me-1" style="color:#fecb00;"></i>
                                    <span>Heavy Equipment Technicians</span>
                                </p>
                                <p>
                                    <i class="bi bi-square-fill me-1" style="color:#fecb00;"></i>
                                    <span>Transport Specialists</span>
                                </p>
                                <p>
                                    <i class="bi bi-square-fill me-1" style="color:#fecb00;"></i>
                                    <span>Rigging Experts</span>
                                </p>
                                <p>
                                    <i class="bi bi-square-fill me-1" style="color:#fecb00;"></i>
                                    <span>Project Supervisors</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card rounded-0 p-sm-3 mx-auto" style="max-width:400px;border:5px solid #fecb00;">
                        <div class="card-body">
                            <h2 class="oswald-medium mb-2">Office Positions</h2>

                            <div class="mt-2 mt-sm-4 lh-lg">
                                <p>
                                    <i class="bi bi-square-fill me-1" style="color:#fecb00;"></i>
                                    <span>Logistics Coordinators</span>
                                </p>
                                <p>
                                    <i class="bi bi-square-fill me-1" style="color:#fecb00;"></i>
                                    <span>Customer Service Representatives</span>
                                </p>
                                <p>
                                    <i class="bi bi-square-fill me-1" style="color:#fecb00;"></i>
                                    <span>Project Estimators</span>
                                </p>
                                <p>
                                    <i class="bi bi-square-fill me-1" style="color:#fecb00;"></i>
                                    <span>Administrative Assistants</span>
                                </p>
                                <p>
                                    <i class="bi bi-square-fill me-1" style="color:#fecb00;"></i>
                                    <span>Safety Compliance Specialists</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>
</main>
<?php require_once './assets/php/Footer.php' ?>