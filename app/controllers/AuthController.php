<?php

class AuthController extends Controller {
    
    public function __construct() {
        // Memulai session agar login bisa diingat oleh browser
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index() {
        // Menampilkan halaman login tunggal untuk semua role
        $this->view('auth/login');
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $user = $this->model('User')->cekLogin($username, $password);

            if ($user) {
                // Menyimpan data user ke dalam Session
                $_SESSION['id_user'] = $user['id_user'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['role'] = $user['role'];

                // --- LOGIKA PEMISAH HALAMAN (ADMIN, PETUGAS, & OWNER) ---
                if ($user['role'] == 'admin') {
                    // Jika role admin, arahkan ke UserController
                    header('Location: ' . BASE_URL . 'UserController/index');
                } elseif ($user['role'] == 'petugas') {
                    // Jika role petugas, arahkan ke PetugasController
                    header('Location: ' . BASE_URL . 'PetugasController/index');
                } elseif ($user['role'] == 'owner') {
                    // Jika role owner, arahkan ke OwnerController
                    header('Location: ' . BASE_URL . 'OwnerController/index');
                } else {
                    // Fallback jika role tidak dikenal atau tidak diset
                    header('Location: ' . BASE_URL . 'UserController/index');
                }
                exit;
            } else {
                echo "<script>alert('Login Gagal! Periksa Username dan Password.'); window.location='".BASE_URL."AuthController';</script>";
            }
        }
    }

    // Fungsi Registrasi Baru
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'nama_lengkap' => $_POST['nama_lengkap'],
                'username'      => $_POST['username'],
                'password'      => $_POST['password'] 
            ];

            if ($this->model('User')->tambahUser($data)) {
                echo "<script>alert('Registrasi Berhasil! Silakan Login.'); window.location='".BASE_URL."AuthController';</script>";
                exit;
            } else {
                echo "<script>alert('Registrasi Gagal!'); window.location='".BASE_URL."AuthController';</script>";
            }
        }
    }

    // --- FUNGSI LOGOUT (VERSI BERSIH TOTAL) ---
    public function logout() {
        // Hapus semua data di variabel $_SESSION
        $_SESSION = [];

        // Hancurkan session di server
        if (session_status() == PHP_SESSION_ACTIVE) {
            session_unset();
            session_destroy();
        }

        // Paksa redirect ke halaman login agar session benar-benar kosong
        header('Location: ' . BASE_URL . 'AuthController');
        exit;
    }
}