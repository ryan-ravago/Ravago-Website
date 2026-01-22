<?php

$projectNames = [];

$folderPath = '../img';

$items = scandir($folderPath);

$directories = array_filter($items, function ($item) use ($folderPath) {
    return is_dir($folderPath . '/' . $item) && $item !== '.' && $item !== '..';
});

foreach ($directories as $directory) {
    $files = glob("../img/{$directory}/1.*");

    if (!empty($files)) {
        $files = array_map(function ($file) {
            return str_replace('\/', '/', $file);
        }, $files);

        $projectName = [];
        $projectName['name'] = $directory;
        $projectName['mainPic'] = $files[0];

        $projectNames[] = $projectName;
        echo $projectName['mainPic'];
    }
}
