<?php

class App {
    protected $controller = 'AuthController'; 
    protected $method = 'index';
    protected $params = [];

    public function __construct() {
        $url = $this->parseURL();

        // 1. Cek Controller
        // Gunakan isset($url[0]) agar tidak error jika URL kosong
        if (isset($url[0])) {
            $controllerFile = '../app/controllers/' . $url[0] . '.php';
            if (file_exists($controllerFile)) {
                $this->controller = $url[0];
                unset($url[0]);
            }
        }

        // Panggil file controllernya
        require_once '../app/controllers/' . $this->controller . '.php';
        
        // Inisialisasi class controller
        $this->controller = new $this->controller;

        // 2. Cek Method
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        // 3. Kelola Parameter
        // Ambil sisa URL sebagai parameter, jika tidak ada set array kosong
        $this->params = $url ? array_values($url) : [];

        // Jalankan controller & method serta kirimkan params jika ada
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    public function parseURL() {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }
        // Kembalikan array kosong jika tidak ada URL yang diinput
        return [];
    }
}