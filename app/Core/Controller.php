<?php
namespace App\Core;

class Controller
{
    public function view($path, $data = [])
    {
        extract($data);
        $content = __DIR__ . "/../Views/$path.php";
        $layout = __DIR__ . "/../Views/layout.php";

        if (file_exists($layout)) {
            require $layout;
        } else {
            require $content;
        }
    }

    public function redirect($url)
    {
        header("Location: $url");
        exit;
    }
}