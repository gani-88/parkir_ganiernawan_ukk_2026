<?php

class OwnerController extends Controller {

    public function __construct() {
        if (session_status() == PHP_SESSION_NONE) session_start();

        // Proteksi: Hanya Owner yang boleh masuk
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'owner') {
            echo "<script>
                    alert('Akses ditolak! Halaman ini khusus Owner.'); 
                    window.location='".BASE_URL."AuthController/logout';
                  </script>";
            exit;
        }
    }

    public function index() {
        $data['title'] = 'Rekap Laporan';
        
        // Logika Filter Tanggal (Default: bulan ini)
        // Ngagunakeun isset pikeun mastikeun data GET aya
        $tgl_mulai = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : date('Y-m-01');
        $tgl_selesai = isset($_GET['tgl_selesai']) ? $_GET['tgl_selesai'] : date('Y-m-d');

        // PERBAIKAN: Ngaran variabel kudu 'parkir' meh sinkron jeung looping di owner/index.php
        // Di view anjeun nganggo mysqli_fetch_assoc($data['parkir'])
        $data['parkir'] = $this->model('UserModel')->getLaporan($tgl_mulai, $tgl_selesai);
        
        $data['tgl_mulai'] = $tgl_mulai;
        $data['tgl_selesai'] = $tgl_selesai;

        $this->view('layout/header', $data);
        $this->view('owner/index', $data); 
        $this->view('layout/footer');
    }
}