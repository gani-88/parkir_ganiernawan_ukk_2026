<?php
class Controller {
    public function view($view, $data = []) {
        $file = "../app/views/" . $view . ".php";
        if (file_exists($file)) {
            if (!empty($data)) extract($data); // Merubah ['data' => $val] jadi $data
            require_once $file;
        } else {
            die("View Error: File $file tidak ditemukan!");
        }
    }

    public function model($model) {
        $file = "../app/models/" . $model . ".php";
        if (file_exists($file)) {
            require_once $file;
            return new $model;
        } else {
            die("Model Error: File $file tidak ditemukan!");
        }
    }
}