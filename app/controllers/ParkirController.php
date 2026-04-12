<?php

class ParkirController extends Controller {

    public function __construct() {
        // Pastikan session sudah dimulai
        if (session_status() == PHP_SESSION_NONE) session_start();

        // Proteksi: Cek apakah user sudah login dan punya role
        // Ini supaya sidebar tidak hilang karena session kosong
        if (!isset($_SESSION['role'])) {
            header("Location: " . BASE_URL . "AuthController/login");
            exit;
        }
    }

    public function index() {
        $data['title'] = 'Monitoring Parkir';
        
        // Sesuaikan nama model dengan file yang kamu punya (biasanya 'UserModel' atau 'ParkirModel')
        // Kita ambil data kendaraan yang statusnya masih 'masuk'
        $data['parkir'] = $this->model('UserModel')->getAllParkir(); 
        
        $this->view('layout/header', $data);
        $this->view('petugas/index', $data);
        $this->view('layout/footer');
    }

    public function keluar($id_parkir) {
        // Logika untuk memproses kendaraan keluar
        if ($this->model('UserModel')->prosesKeluar($id_parkir)) {
            // SETELAH KELUAR: Redirect kembali ke halaman petugas
            // JANGAN gunakan session_destroy di sini agar sidebar tidak hilang
            header("Location: " . BASE_URL . "PetugasController/index");
            exit;
        } else {
            echo "<script>alert('Gagal memproses keluar'); window.history.back();</script>";
        }
    }
}