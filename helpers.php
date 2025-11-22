<?php

function view($path, $data = [], $layout = 'layout')
{
    extract($data);

    $content = __DIR__ . "/app/Views/$path.php"; // Absolute path
    
    if (!file_exists($content)) {
        require $content;
        echo "View not found: $content";
    }

    $layoutFile = __DIR__ . "/app/Views/$layout.php";


    if (file_exists($layoutFile)) {
        require $layoutFile;
    } else {
        require $content;
    }
}

function redirect($path)
{

    header("Location: $path");

    exit;
}