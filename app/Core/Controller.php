<?php
namespace App\Core;

class Controller {
    protected function view($name, $data = []) {
        extract($data);
        require_once __DIR__ . "/../Views/{$name}.php";
    }

    protected function redirect($url) {
        header("Location: {$url}");
        exit;
    }
}
