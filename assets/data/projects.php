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


// Display all directories
$dataImages = [];
$dataImage = [];

$folderPath = '../img';

$items = scandir($folderPath);

$directories = array_filter($items, function ($item) use ($folderPath) {
    return is_dir($folderPath . '/' . $item) && $item !== '.' && $item !== '..';
});

foreach ($directories as $directory) {
    $dataImage['name'] = $directory;
    $dataImage['images'] = displayFiles($folderPath . '/' . $directory);

    array_push($dataImages, $dataImage);
}

?>

<script>
    console.log(JSON.parse('<?= json_encode($dataImages) ?>'))
</script>