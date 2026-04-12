<?php

class Admin extends Controller {
    
    // 1. Menampilkan Dashboard Utama
    public function index() {
        $data['judul'] = 'Dashboard Admin';
        $this->view('admin/dashboard', $data);
    }

    // 2. Proses Kendaraan Masuk (Input ke tb_kendaraan & tb_transaksi)
    public function tambah() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $conn = $this->koneksi();
            
            // Sanitasi input agar aman dari SQL Injection
            $plat   = mysqli_real_escape_string($conn, $_POST['plat_nomor']);
            $jenis_kendaraan  = mysqli_real_escape_string($conn, $_POST['jenis_kendaraan']);
            $waktu  = date('Y-m-d H:i:s');
            
            // TAHAP 1: Simpan identitas ke tb_kendaraan
            // PERBAIKAN: Nama kolom diperbaiki dari jenis_kendaraan_kendaraan ke jenis_kendaraan
            $queryKen = "INSERT INTO tb_kendaraan (plat_nomor, jenis_kendaraan) 
                         VALUES ('$plat', '$jenis_kendaraan')";
            
            if (mysqli_query($conn, $queryKen)) {
                $id_kendaraan = mysqli_insert_id($conn);

                // TAHAP 2: Simpan aktivitas ke tb_transaksi (Pakai id_area 1)
                // Pastikan nama kolom id_parkir atau id_transaksi sesuai database Anda
                $queryTrans = "INSERT INTO tb_transaksi (id_kendaraan, waktu_masuk, status, id_area) 
                               VALUES ('$id_kendaraan', '$waktu', 'masuk', '1')";

                if (mysqli_query($conn, $queryTrans)) {
                    // TAHAP 3: Update kuota area parkir (+1)
                    mysqli_query($conn, "UPDATE tb_area_parkir SET terisi = terisi + 1 WHERE id_area = '1'");
                    
                    header('Location: ' . BASE_URL . 'admin');
                    exit;
                } else {
                    $error = mysqli_error($conn);
                    if (strpos($error, 'foreign key constraint fails') !== false) {
                        die("Error: Data Area Parkir ID 1 tidak ada. Isi tb_area_parkir dulu!");
                    }
                    die("Gagal di tb_transaksi: " . $error);
                }
            } else {
                die("Gagal di tb_kendaraan: " . mysqli_error($conn));
            }
        }
    }

    // 3. Proses Kendaraan Keluar
    public function keluar($id_transaksi) {
        $conn = $this->koneksi();
        $waktu_sekarang = date('Y-m-d H:i:s');

        // Pastikan ID aman untuk query
        $id_transaksi = mysqli_real_escape_string($conn, $id_transaksi);

        // TAHAP 1: Update status dan waktu keluar di tb_transaksi
        // Sesuaikan nama kolom ID (id_transaksi atau id_parkir)
        $queryKeluar = "UPDATE tb_transaksi SET 
                        waktu_keluar = '$waktu_sekarang', 
                        status = 'keluar' 
                        WHERE id_transaksi = '$id_transaksi'";

        if (mysqli_query($conn, $queryKeluar)) {
            // TAHAP 2: Kurangi jumlah kendaraan terisi di area parkir (-1)
            mysqli_query($conn, "UPDATE tb_area_parkir SET terisi = terisi - 1 WHERE id_area = '1'");

            // Kembali ke dashboard
            header('Location: ' . BASE_URL . 'admin');
            exit;
        } else {
            die("Gagal memproses keluar: " . mysqli_error($conn));
        }
    }

    // Fungsi bantu koneksi database
    private function koneksi() {
        return mysqli_connect('localhost', 'root', '', 'aplikasi_parkir');
    }
}