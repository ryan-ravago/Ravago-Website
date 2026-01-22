<?php
// Display all files
function displayFiles($folderPath)
{
    $images = [];
    $files = scandir($folderPath);
    $files = array_diff($files, array('.', '..'));

    foreach ($files as $file) {
        array_push($images, $file);
    }

    return $images;
}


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

        $project = [];
        $project['id'] = $id++;
        $project['name'] = $directory;
        // $project['mainPic'] = $files[0];
        $project['images'] = displayFiles("$folderPath/$directory");

        $projects[] = $project;
    }
}

$aosDelay = 0;

$ids = array_column($projects, 'id');

$foundElement = null;

$searchId = intval($_GET['project-id']);

if (isset($_GET['project-id']) && in_array($searchId, $ids)) {
    // Loop through the array to find the matching ID
    foreach ($projects as $project) {
        if ($project['id'] === $searchId) {
            $foundElement = $project;
            break;
        }
    }
    $html_content = file_get_contents("./assets/img/{$foundElement['name']}/description.html");
?>
    <?php require_once './assets/php/Header.php' ?>
    <main>
        <section id="project" class="bg-white">
            <div class="project-wrapper">
                <button type="button" class="btn btn-warning mb-3 btn-sm d-none d-lg-inline-block" onclick="window.history.back()" data-aos="fade-up" data-aos-duration="800" data-aos-once="true">
                    <i class="bi bi-arrow-left-circle fs-5"></i> <span class="fs-5 ms-1">Back</span>
                </button>
                <div data-aos="fade-up" data-aos-duration="800" data-aos-once="true">
                    <!-- <BackLink /> -->
                    <div id="carousel-header" class="carousel slide border border-2 border-light-subtle">
                        <div class="carousel-indicators">
                            <?php
                            $i = -1;
                            foreach ($foundElement['images'] as $ind => $image) {
                                $i++;
                                $fileExtension = strtolower(pathinfo($image, PATHINFO_EXTENSION));

                                if ($fileExtension !== 'jpg' && $fileExtension !== 'jpeg' && $fileExtension !== 'png') {
                                    $i--;
                                    continue;
                                } else {
                                    if ($i == 0) {
                                        echo '<button type="button" data-bs-target="#carousel-header" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>';
                                    } else {
                                        echo '<button type="button" data-bs-target="#carousel-header" data-bs-slide-to="' . $i . '" aria-label="Slide ' . ($i + 1) . '"></button>';
                                    }
                                }

                            ?>
                            <?php
                            }
                            ?>
                        </div>
                        <div class="carousel-inner">
                            <?php
                            $j = -1;
                            foreach ($foundElement['images'] as $ind => $image) {
                                $j++;
                                $fileExtension = strtolower(pathinfo($image, PATHINFO_EXTENSION));

                                $imgSrc = "./assets/img/{$foundElement['name']}/$image";

                                if ($fileExtension !== 'jpg' && $fileExtension !== 'jpeg' && $fileExtension !== 'png') {
                                    $j--;
                                    continue;
                                } else {
                            ?>
                                    <div class="carousel-item <?= $ind == 0 ? 'active' : '' ?>">
                                        <img src="<?= $imgSrc ?>" class="slide-img object-fit-contain">
                                        <div class="carousel-caption d-none d-md-block">
                                            <!-- <h5>First slide label</h5>
                                    <p>Some representative placeholder content for the first slide.</p> -->
                                        </div>
                                    </div>
                            <?php
                                }
                            }
                            ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carousel-header" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon bg-dark" aria-hidden="true"></span>
                            <!-- <i class="bi bi-chevron-left text-warning fs-1 fw-extrabold"></i> -->
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carousel-header" data-bs-slide="next">
                            <span class="carousel-control-next-icon bg-dark" aria-hidden="true"></span>
                            <!-- <i class="bi bi-chevron-right text-warning fs-1 fw-extrabold"></i> -->
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>

                    <div class="d-flex justify-content-center mt-4 d-lg-none">
                        <button type="button" class="btn btn-warning" onclick="window.history.back()">
                            <i class="bi bi-arrow-left-circle"></i> <span class="ms-1">Back</span>
                        </button>
                    </div>

                    <p class="oswald-medium project-title mx-auto" style="max-width:700px;"><?= $project['name'] ?> Project</p>
                </div>

                <div
                    class="project-content mx-auto"
                    data-aos="fade-up"
                    data-aos-duration="800"
                    data-aos-once="true"
                    style="max-width:700px;">
                    <?= $html_content ?>
                </div>

                <div class="mx-auto d-flex justify-content-center mt-5 gap-4" data-aos="fade-up" data-aos-duration="800" data-aos-once="true">
                    <?php
                    if ($searchId > 1) {
                        $prevId = $searchId - 1;
                    } else {
                        $prevId = 1;
                    }

                    if ($searchId < count($projects)) {
                        $nextId = $searchId + 1;
                    } else {
                        $nextId = count($projects);
                    }
                    ?>
                    <a
                        href="project.php?project-id=<?= $prevId ?>"
                        class="text-decoration-none btn btn-dark <?= $searchId == 1 ? 'disabled' : '' ?>">
                        <i class="bi bi-chevron-left"></i>
                        <span>Previous</span>
                    </a>
                    <a
                        href="project.php?project-id=<?= $nextId ?>"
                        class="text-decoration-none btn btn-dark <?= $searchId == count($projects) ? 'disabled' : '' ?>">
                        <span>Next</span>
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
            </div>
        </section>

    </main>
    <?php require_once './assets/php/Footer.php' ?>
<?php
} else {
    header('location: projects.php');
    return;
}

?>