<?php

class PetugasController extends Controller {

    public function __construct() {
        // Cek apakah sudah login
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        // PROTEKSI: Diperbaiki agar Admin juga bisa akses (karena di foto kamu login sebagai Admin)
        // Jika role bukan petugas DAN bukan admin, baru dilempar ke login
        if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'petugas' && $_SESSION['role'] !== 'admin')) {
            header('Location: ' . BASE_URL . 'AuthController');
            exit;
        }
    }

    public function index() {
        $data['title'] = 'Halaman Petugas';
        // Memanggil model 'UserModel' sesuai dengan file yang kamu miliki
        $data['parkir'] = $this->model('UserModel')->getAllParkir();
        
        $this->view('layout/header', $data);
        $this->view('petugas/index', $data);
        $this->view('layout/footer');
    }

    public function tambah() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Memanggil model 'UserModel'
            if ($this->model('UserModel')->tambahKendaraanMasuk($_POST)) {
                header('Location: ' . BASE_URL . 'PetugasController');
                exit;
            }
        }
    }

    // --- FUNGSI UNTUK MEMFUNGSIKAN TOMBOL KELUAR ---
    public function keluar($id) {
        // Memanggil fungsi prosesKeluar yang ada di model UserModel.php
        if ($this->model('UserModel')->prosesKeluar($id)) {
            // REFRESH KE INDEX: Pastikan redirect ke index agar sidebar dimuat ulang dengan benar
            header('Location: ' . BASE_URL . 'PetugasController/index');
            exit;
        } else {
            // Jika gagal, munculkan peringatan
            echo "<script>alert('Gagal memproses data!'); window.location='".BASE_URL."PetugasController/index';</script>";
        }
    }
}