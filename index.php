<?php
// $projects = json_decode(file_get_contents('assets/data/projects.json'), true);

$projects = [];

$folderPath = './assets/img';

$items = scandir($folderPath);

$directories = array_filter($items, function ($item) use ($folderPath) {
    return is_dir($folderPath . '/' . $item) && $item !== '.' && $item !== '..';
});

$id = 1;
foreach ($directories as $directory) {
    $files = glob("{$folderPath}/{$directory}/1.*");

    if (!empty($files)) {
        $files = array_map(function ($file) {
            return str_replace('\/', '/', $file);
        }, $files);

        $projectName = [];
        $projectName['id'] = $id++;
        $projectName['name'] = $directory;
        $projectName['mainPic'] = $files[0];

        $projects[] = $projectName;
    }
}

$aosDelay = 0;

$videos = [
    '1.mp4',
    '2.mp4',
    '3.mp4',
    '4.mp4',
    '5.mp4',
    '6.mp4',
    '7.mp4',
];

shuffle($videos);

?>
<?php require_once './assets/php/Header.php' ?>
<main>
    <!-- Hero Section -->
    <section id="hero" class="hero">
        <!-- <img src="./assets/img/pexels-pixabay-532079.jpg" class="position-fixed w-100 object-fit-cover h-100" style="z-index: -2;" alt="pic"> -->
        <video src="./assets/vid/<?= $videos[0] ?>" class="position-fixed w-100 object-fit-cover h-100" style="z-index: -2;" alt="pic" muted autoplay loop></video>
        <div class="hero-overlay bg-black opacity-50 position-fixed top-0 start-0 object-fit-cover w-100 h-100" style="z-index: -1;"></div>
        <div class="hero-content d-flex flex-column justify-content-center align-items-center" style="margin-top:50px;">
            <h1 class="oswald-bold w-100 text-center mx-auto" style="max-width:700px;" data-aos="fade-up" data-aos-duration="800" data-aos-once="true">Your Complete Lifting & Transport Solutions Provider</h1>
            <p class="mt-4 text-center" style="font-size:17px;max-width:700px;" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200" data-aos-once="true">From start to finish, we take care of everything—equipment, logistics, permits, and compliance—so you can focus on what matters. No stress, no hassle, just results. We Handle Everything!</p>
            <a href="./contact.php" id="hero-btn" class="btn border-0 rounded-0 mt-4 fw-bold" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300" data-aos-once="true">
                Rent Now
            </a>
        </div>
    </section>
    <!-- Hero Section -->

    <!-- Why Choose Us Section -->
    <section id="why-choose-us" class="bg-white">
        <div class="lower-section mx-auto">
            <div class="about-content w-100" data-aos="fade-up" data-aos-duration="800" data-aos-once="true">
                <p class="why-choose-us-heading text-center">Why Choose us?</p>
                <p class="section-body text-center mx-auto mt-4" style="max-width:700px;">We deliver reliable lifting and transport solutions with a focus on safety and efficiency. Our experienced team ensures smooth, hassle-free service tailored to your specific needs.</p>
                <img src="./assets/img/5-star-rating.png" class="img-fluid d-block mx-auto mt-3" style="max-width:180px;" alt="">
            </div>
        </div>
    </section>
    <!-- Why Choose Us Section -->

    <!-- Certifications Section -->
    <section id="certifications" class="bg-light">
        <div class="lower-section mx-auto">
            <div class="about-content w-100" data-aos="fade-up" data-aos-duration="800" data-aos-once="true">
                <h2 class="section-text">CERTIFICATIONS</h2>
                <p class="section-heading">Certified Excellence</p>
                <p class="section-body">
                    As an ISO-certified company, we uphold the highest international standards, ensuring exceptional quality, safety, and continuous improvement in all that we do.
                    <br>
                    <a
                        href="./certifications.php"
                        data-aos="fade-up"
                        data-aos-duration="800"
                        data-aos-once="true"
                        data-aos-delay="150"
                        class="text-decoration-none text-dark text-center px-3 py-2 mt-3 d-inline-block fw-bold"
                        style="background-color:#fecb00;font-size:15px;">Learn more
                    </a>
                </p>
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
                    src="./assets/img/bureau-veritas.png"
                    alt="truck image"
                    style="height:300px;"
                    class="img-fluid w-100 object-fit-contain mt-xl-0 mt-4" />
            </div>
        </div>
    </section>
    <!-- Certifications Section -->

    <!-- About Section -->
    <section id="about">
        <div class="lower-section mx-auto">
            <div class="about-content w-100" data-aos="fade-up" data-aos-duration="800" data-aos-once="true">
                <h2 class="section-text">ABOUT US</h2>
                <p class="section-heading">Dedicated to Smooth Solutions</p>
                <p class="section-body">
                    Ravago Equipment Rentals, Inc. has been a pioneer in the Philippines' crane and lifting industry. Backed by a large fleet of lifting and transport equipment, we deliver prompt, high-quality service with safety at the core of everything we do.
                    <br>
                    <a
                        href="./about.php"
                        data-aos="fade-up"
                        data-aos-duration="800"
                        data-aos-once="true"
                        data-aos-delay="150"
                        class="text-decoration-none text-dark text-center px-3 py-2 mt-3 d-inline-block fw-bold"
                        style="background-color:#fecb00;font-size:15px;">Learn more
                    </a>
                </p>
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
                    src="./assets/img/dji_export_1655861815070.jpg"
                    alt="truck image"
                    style="aspect-ratio: 1.77/1.4;"
                    data-bs-target="#img-modal"
                    data-bs-toggle="modal"
                    class="img-fluid object-fit-cover modal-pic-trigger mt-xl-0 mt-4" />
            </div>
        </div>
    </section>
    <!-- About Section -->

    <!-- Services Section -->
    <section id="services" class="bg-light">
        <div id="services-wrapper" class="services-cards mx-auto bg-light">
            <div class="services-content" data-aos="fade-up" data-aos-duration="800" data-aos-once="true">
                <h2 class="section-text">OUR SERVICES</h2>
                <p class="section-heading">Complete Service Solutions</p>
                <p class="section-body">
                    Our services include lifting, transport, logistics, manlift, and permit handling—everything you need to get the job done right.
                    <br>
                    <a
                        href="./services.php"
                        data-aos="fade-up"
                        data-aos-duration="800"
                        data-aos-once="true"
                        data-aos-delay="150"
                        class="text-decoration-none text-dark text-center px-3 py-2 mt-3 d-inline-block fw-bold"
                        style="background-color:#fecb00;font-size:15px;">Learn more
                    </a>
                </p>
            </div>
            <div class="services-card bg-white d-flex flex-column gap-2" data-aos="fade-up" data-aos-duration="800" data-aos-once="true" data-aos-delay="100">
                <div class="service-img">
                    <!-- <img src="./assets/img/—Pngtree—tower crane_8530271.png" class="img-fluid d-block mx-auto" alt="lifting pic" style="width:110px;"> -->
                    <img src="./assets/img/i_crane.png" class="img-fluid d-block mx-auto" alt="lifting pic" style="width:110px;">
                </div>
                <div class="service-card-header">
                    <p class="section-card-title oswald-bold">Lifting</p>
                </div>
                <div class="service-card-body">
                    <p class="section-body mt-0">
                        Safe, precise lifting solutions using the right machinery and skilled operators—no matter how complex the job.
                    </p>
                </div>
            </div>
            <div class="services-card bg-white d-flex flex-column gap-2" data-aos="fade-up" data-aos-duration="800" data-aos-once="true" data-aos-delay="200">
                <div class="service-img">
                    <!-- <img src="./assets/img/dumptruck.png" class="img-fluid d-block mx-auto" alt="lifting pic" alt="transport pic" style="width:130px;"> -->
                    <img src="./assets/img/flat-bed-truck.png" class="img-fluid d-block mx-auto" alt="lifting pic" alt="transport pic" style="width:130px;">
                </div>
                <div class="service-card-header">
                    <p class="section-card-title oswald-bold">Transport</p>
                </div>
                <div class="service-card-body">
                    <p class="section-body mt-0">
                        From route planning and permits to secure, our transport services ensure safe and efficient movement of equipment, materials and more - wherever your project needs them.
                    </p>
                </div>
            </div>
            <div class="services-card bg-white d-flex flex-column gap-2" data-aos="fade-up" data-aos-duration="800" data-aos-once="true" data-aos-delay="300">
                <div class="service-img">
                    <!-- <img src="./assets/img/access.png" class="img-fluid d-block mx-auto" alt="lifting pic" alt="access pic" style="width:90px;"> -->
                    <img src="./assets/img/aerial-man-lift.png" class="img-fluid d-block mx-auto" alt="lifting pic" alt="access pic" style="width:90px;">
                </div>
                <div class="service-card-header">
                    <p class="section-card-title oswald-bold">Manlift</p>
                </div>
                <div class="service-card-body">
                    <p class="section-body mt-0">
                        We provide safe and efficient manlift solutions—ideal for working at height in hard-to-reach areas.
                    </p>
                </div>
            </div>
        </div>
    </section>
    <!-- Services Section -->

    <!-- Projects Section -->
    <section id="projects" class="bg-white">
        <div class="home-projects-wrapper mx-auto">
            <div class="w-100" data-aos="fade-up" data-aos-duration="800" data-aos-once="true">
                <h2 class="section-text">PROJECTS</h2>
                <p class="section-heading">Real Results, Delivered</p>
                <div class="projects-home-wrapper">
                    <div
                        class="project"
                        data-aos="fade-up"
                        data-aos-duration="800"
                        data-aos-once="true"
                        data-aos-delay="300">
                        <iframe class="w-100" height="190" src="https://www.youtube.com/embed/MzXHOARmjfo" title="Philippines:Ravago Blade Lifter, Windmill transport and erection, Cranes, SPMT,multiaxle, Rent, Hire" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                    <div
                        class="project"
                        data-aos="fade-up"
                        data-aos-duration="800"
                        data-aos-once="true"
                        data-aos-delay="300">
                        <iframe class="w-100" height="190" width="914" height="514" src="https://www.youtube.com/embed/zWnRiqRJ6k8" title="Philippines: Ravago Multiaxle Cryotank(VIE) Transport, Cranes, Rental, Hire" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                    <div
                        class="project"
                        data-aos="fade-up"
                        data-aos-duration="800"
                        data-aos-once="true"
                        data-aos-delay="300">
                        <iframe class="w-100" height="190" src="https://www.youtube.com/embed/4jfeoHKFqIU" title="Philippines: Ravago Cranes MRT Line 7 Train Coach Transport, Multiaxle, SPMT, Rental, Hire." frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                    <?php
                    foreach ($projects as $ind => $proj) {
                        $aosDelay += 150;
                        if ($ind > 2) break;
                    ?>
                        <div
                            class="project"
                            data-aos="fade-up"
                            data-aos-duration="800"
                            data-aos-once="true"
                            data-aos-delay="150">
                            <a href="project.php?project-id=<?= $proj['id'] ?>">
                                <div class="overflow-hidden group">
                                    <div class="position-absolute text-white" style="max-width:15rem;z-index:20;top:50%;left:50%;transform:translate(-50%,-50%);">
                                        <p class="oswald-medium text-center d-none d-md-block" style="font-size:1.5rem;line-height:2rem;"><?= $proj['name'] ?></p>
                                        <p class="oswald-medium text-center d-block d-md-none" style="font-size:1rem;line-height:1.3rem;"><?= $proj['name'] ?></p>
                                        <!-- <p class="text-center oswald-light group" style="font-size:0.875rem;line-height:1.25rem;">Lorem ipsum dolor sit.</p> -->
                                        <div class="bg-white w-100" style="margin-top:0.5rem;height:2px;"></div>
                                    </div>
                                    <div class="bg-black position-absolute object-fit-cover w-100 group-hover:opacity-50" style="z-index:10;height:100%;"></div>
                                    <div class="w-100 position-relative group-hover:scale-105" style="aspect-ratio:1/1;">
                                        <img src="<?= $proj['mainPic'] ?>" alt="lifting pic" class="object-fit-cover w-100 h-100">
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php } ?>
                </div>
                <div class="d-flex justify-content-center">
                    <!-- <a
                        href="projects.php"
                        data-aos="fade-up"
                        data-aos-duration="800"
                        data-aos-once="true"
                        data-aos-delay="150"
                        class="text-decoration-none text-dark rounded-pill text-center px-4 py-3 oswald-medium fs-5 d-none d-sm-block"
                        style="background-color:#fecb00;">See All Projects
                    </a> -->
                    <a
                        href="projects.php"
                        data-aos="fade-up"
                        data-aos-duration="800"
                        data-aos-once="true"
                        data-aos-delay="150"
                        class="text-decoration-none text-dark text-center px-3 py-2 mt-3 d-inline-block fw-bold"
                        style="background-color:#fecb00;">Learn more
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- Projects Section -->
</main>
<?php require_once './assets/php/Footer.php' ?>