<?php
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

$projectsPerPage = 6; // Number of projects to display per page
$totalProjects = count($projects); // Total number of projects
$totalPages = ceil($totalProjects / $projectsPerPage) + 1; // Total pages (rounded up)
$currentPage = isset($_GET['page']) ? $_GET['page'] : 1; // Get current page or default to 1

// Ensure current page is between 1 and total pages
if ($currentPage < 1) {
    $currentPage = 1;
} elseif ($currentPage > $totalPages) {
    $currentPage = $totalPages;
}


?>
<?php require_once './assets/php/Header.php' ?>
<main>
    <section id="projects" class="bg-white">
        <p
            class="roboto-bold w-100 text-center mx-auto text-black section-heading"
            style="max-width:865px;line-height:1.25;"
            data-aos="fade-up"
            data-aos-duration="800"
            data-aos-once="true">
            Projects
        </p>
        <div class="projects-wrapper">
            <?php if ($currentPage == 1) { ?>
                <div
                    class="project"
                    data-aos="fade-up"
                    data-aos-duration="800"
                    data-aos-once="true"
                    data-aos-delay="300">
                    <iframe class="w-100" height="190" src="https://www.youtube.com/embed/EQC6D0gKRtA" title="Philippines: Ravago (INEOS, AMPOL Petrochem, Refinery module loadout), SPMT, SPT, Multiaxle, Cranes" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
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
                    <iframe class="w-100" height="190" src="https://www.youtube.com/embed/LgPB51NgKd8" title="Philippines:Ravago 1500 Tons (Refinery Module Loadout)SPMT, SPT, Multiaxle, Cranes, Rent, Hire" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
                <div
                    class="project"
                    data-aos="fade-up"
                    data-aos-duration="800"
                    data-aos-once="true"
                    data-aos-delay="300">
                    <iframe class="w-100" height="190" src="https://www.youtube.com/embed/4jfeoHKFqIU" title="Philippines: Ravago Cranes MRT Line 7 Train Coach Transport, Multiaxle, SPMT, Rental, Hire." frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
                <div
                    class="project"
                    data-aos="fade-up"
                    data-aos-duration="800"
                    data-aos-once="true"
                    data-aos-delay="300">
                    <iframe class="w-100" height="190" src="https://www.youtube.com/embed/WmtcR4MYFNc" title="Philippines: Ravago (Refinery Module Loadout) SPMT, SPT, Multiaxle, Cranes, Rent, Hire" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
                <div
                    class="project"
                    data-aos="fade-up"
                    data-aos-duration="800"
                    data-aos-once="true"
                    data-aos-delay="300">
                    <iframe class="w-100" height="190" src="https://www.youtube.com/embed/zWnRiqRJ6k8" title="Philippines: Ravago Multiaxle Cryotank(VIE) Transport, Cranes, Rental, Hire" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
                <div
                    class="project"
                    data-aos="fade-up"
                    data-aos-duration="800"
                    data-aos-once="true"
                    data-aos-delay="300">
                    <iframe class="w-100" height="190" src="https://www.youtube.com/embed/kXJE2r6gHMA" title="Philippines: Ravago Cranes &amp; SPMT (LNG tank loadout) Rental, Hire, multiaxle. 1080p" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>

                <?php
            }
            // foreach ($projects as $ind => $proj) {
            //     if ($ind > 11) break;
            if ($currentPage != 1) {
                // $startIndex = ($currentPage - 1) * $projectsPerPage; // Calculate the starting index
                $startIndex = ($currentPage - 2) * $projectsPerPage;
                $projectsToShow = array_slice($projects, $startIndex, $projectsPerPage); // Slice the array to get the projects for the current page

                foreach ($projectsToShow as $proj) {
                ?>
                    <div
                        class="project"
                        data-aos="fade-up"
                        data-aos-duration="800"
                        data-aos-once="true"
                        data-aos-delay="200">
                        <a href="project.php?project-id=<?= $proj['id'] ?>">
                            <div class="overflow-hidden group">
                                <div class="position-absolute text-white" style="max-width:15rem;z-index:20;top:50%;left:50%;transform:translate(-50%,-50%);">
                                    <p class="oswald-medium text-center d-none d-md-block" style="font-size:1.5rem;line-height:2rem;"><?= $proj['name'] ?></p>
                                    <p class="oswald-medium text-center d-block d-md-none" style="font-size:1rem;line-height:1.3rem;"><?= $proj['name'] ?></p>

                                    <!-- <p class="text-center oswald-light group" style="font-size:0.875rem;line-height:1.25rem;">Lorem ipsum dolor sit.</p> -->
                                    <div class="bg-white w-100" style="margin-top:0.5rem;height:2px;"></div>
                                </div>
                                <div class="bg-black position-absolute object-fit-cover w-100 h-100 group-hover:opacity-50" style="z-index:10;"></div>
                                <div class="w-100 position-relative group-hover:scale-105" style="aspect-ratio:1/1;">
                                    <img src="<?= $proj['mainPic'] ?>" alt="lifting pic" class="object-fit-cover w-100 h-100">
                                </div>
                            </div>
                        </a>
                    </div>
            <?php
                }
            }
            ?>
        </div>
        <!-- <button
            id="load-more-projects-btn"
            class="btn btn-dark mx-auto d-block mb-5"
            data-aos="fade-up"
            data-aos-duration="800"
            data-aos-once="true"
            data-aos-delay="200">Load More</button> -->

        <?php
        echo "<div class='d-flex justify-content-center'>
                <ul class='pagination pagination-warning'>";
        if ($currentPage > 1) {
            echo "<li class='page-item'>
                    <a class='page-link' href='?page=" . ($currentPage - 1) . "'>Previous</a>
                </li>";
        }

        for ($i = 1; $i <= $totalPages; $i++) {
            if ($i == $currentPage) {
                echo "<li class='page-item active'>
                        <a class='page-link' href='?page=$currentPage'>$i</a>
                    </li>"; // Highlight the current page
            } else {
                echo "<li class='page-item'>
                        <a class='page-link' href='?page=$i'>$i</a>
                    </li>";
            }
        }

        if ($currentPage < $totalPages) {
            echo "<li class='page-item'>
                    <a class='page-link' href='?page=" . ($currentPage + 1) . "'>Next</a>
                </li>";
        }
        echo "</ul>
            </div>";
        ?>

    </section>
</main>
<?php require_once './assets/php/Footer.php' ?>