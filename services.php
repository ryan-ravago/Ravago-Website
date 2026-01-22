<?php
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
    2 => [
        "Manlift",
        "Articulated Manlift",
        "Scissor Lift"
    ],
    3 => [
        "Backhoe",
        "Generator Set",
        "Tower Light",
        // "Goldhofer"
    ],
];

$i = -1;

?>
<?php require_once './assets/php/Header.php' ?>
<main>
    <!-- {/* Second Section */} -->
    <div class="bg-white">
        <div class="rental-services mx-auto">
            <div
                class="w-100"
                data-aos="fade-up"
                data-aos-duration="800"
                data-aos-once="true">
                <h2 class="section-text">SALES RENTALS</h2>
                <p class="section-heading">Rental Services</p>
                <p class="section-body">
                    We offer a wide range of rental equipment, including cranes, trucks, trailers, and other heavy machinery—delivered with safe, timely, and high-quality service to meet your lifting and transport needs.
                </p>
            </div>
            <!-- {/* 4 columns */} -->
            <div
                class="rental-services-wrapper"
                data-aos="fade-up"
                data-aos-duration="800"
                data-aos-once="true"
                data-aos-delay="150">
                <?php
                foreach ($serviceHeaders as $header) {
                    $i++;
                ?>
                    <div class="rental-service">
                        <div class="">
                            <div class="next-img" style="height:14rem;">
                                <!-- <p
                                    class="position-absolute text-white px-3 py-2 border border-white border-2 rounded-pill roboto-medium modal-pic-trigger"
                                    style="cursor:pointer;z-index:20;top:50%;left:50%;transform:translate(-50%,-50%);"
                                    src="./assets/img/<?= $header['img'] ?>"
                                    data-bs-target="#img-modal"
                                    data-bs-toggle="modal">
                                    View Image
                                </p>
                                <div class="bg-black position-absolute object-fit-cover w-100 opacity-25" style="z-index:10;height:100%;"></div> -->
                                <img
                                    src="assets/img/<?= $header['img'] ?>"
                                    alt="Rental Service Pic"
                                    data-bs-target="#img-modal"
                                    data-bs-toggle="modal"
                                    class="position-absolute object-fit-cover h-100 modal-pic-trigger" />
                            </div>
                        </div>
                        <div class="service-card-header" style="margin-top:1.75rem">
                            <p class="section-card-title oswald-bold"><?= $header['title'] ?></p>
                        </div>
                        <div class="service-card-body">
                            <ul class="section-body mt-0">
                                <?php foreach ($services[$i] as $serviceOfTitle) { ?>
                                    <li style="line-height: 2;"><?= $serviceOfTitle ?></li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <!-- {/* Second Section */} -->
</main>
<?php require_once './assets/php/Footer.php' ?>