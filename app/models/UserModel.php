<?php

class UserModel {
    private $db;

    public function __construct() {
        // Koneksi ke database
        $this->db = mysqli_connect('localhost', 'root', '', 'aplikasi_parkir');
        
        if (!$this->db) {
            die("Koneksi Database Gagal: " . mysqli_connect_error());
        }
    }

    // Mengambil data kendaraan yang masih parkir (status masuk)
    public function getAllParkir() {
        // Lakukan JOIN agar plat_nomor muncul
        $query = "SELECT tb_transaksi.*, tb_kendaraan.plat_nomor, tb_kendaraan.jenis_kendaraan 
                  FROM tb_transaksi 
                  INNER JOIN tb_kendaraan ON tb_transaksi.id_kendaraan = tb_kendaraan.id_kendaraan
                  WHERE tb_transaksi.status = 'masuk'"; 
        $result = mysqli_query($this->db, $query);
        return $result;
    }

    // Fungsi untuk filter laporan Owner
    public function getLaporan($tgl_mulai, $tgl_selesai) {
        $mulai = mysqli_real_escape_string($this->db, $tgl_mulai);
        $selesai = mysqli_real_escape_string($this->db, $tgl_selesai);

        // Menggunakan DATE() untuk perbandingan tanggal yang akurat
        $query = "SELECT tb_transaksi.*, tb_kendaraan.plat_nomor, tb_kendaraan.jenis_kendaraan 
                  FROM tb_transaksi 
                  INNER JOIN tb_kendaraan ON tb_transaksi.id_kendaraan = tb_kendaraan.id_kendaraan
                  WHERE DATE(tb_transaksi.waktu_masuk) BETWEEN '$mulai' AND '$selesai'
                  ORDER BY tb_transaksi.waktu_masuk DESC";
        
        $result = mysqli_query($this->db, $query);
        return $result;
    }

    // Fungsi untuk mengambil satu data transaksi (PENTING untuk Cetak Struk)
    public function getTransaksiById($id) {
        $id = mysqli_real_escape_string($this->db, $id);
        $query = "SELECT tb_transaksi.*, tb_kendaraan.plat_nomor, tb_kendaraan.jenis_kendaraan 
                  FROM tb_transaksi 
                  INNER JOIN tb_kendaraan ON tb_transaksi.id_kendaraan = tb_kendaraan.id_kendaraan
                  WHERE tb_transaksi.id_parkir = '$id'";
        $result = mysqli_query($this->db, $query);
        return mysqli_fetch_assoc($result);
    }

    // Fungsi untuk memproses kendaraan keluar
    public function prosesKeluar($id) {
        $id = mysqli_real_escape_string($this->db, $id);
        $waktu_keluar = date('Y-m-d H:i:s');
        
        // Logika Biaya (Bisa kamu kembangkan sendiri rumusnya nanti)
        // Misal: FLAT 5000
        $biaya_total = 5000; 

        $query = "UPDATE tb_transaksi SET 
                  waktu_keluar = '$waktu_keluar', 
                  status = 'keluar',
                  biaya_total = '$biaya_total' 
                  WHERE id_parkir = '$id'";
        
        return mysqli_query($this->db, $query);
    }

    public function tambahKendaraanMasuk($data) {
        $plat = mysqli_real_escape_string($this->db, strtoupper($data['plat_nomor']));
        $jenis = mysqli_real_escape_string($this->db, $data['jenis_kendaraan']);
        $waktu_masuk = date('Y-m-d H:i:s');

        // 1. Cari ID Kendaraan berdasarkan plat nomor
        $cek = mysqli_query($this->db, "SELECT id_kendaraan FROM tb_kendaraan WHERE plat_nomor = '$plat'");
        
        if(mysqli_num_rows($cek) > 0) {
            $row = mysqli_fetch_assoc($cek);
            $id_kendaraan = $row['id_kendaraan'];
            
            // Update jenis kendaraan jika berbeda (misal plat sama tapi jenis kendaraan beda)
            mysqli_query($this->db, "UPDATE tb_kendaraan SET jenis_kendaraan = '$jenis' WHERE id_kendaraan = '$id_kendaraan'");
        } else {
            // Jika belum ada di tb_kendaraan, insert data baru
            mysqli_query($this->db, "INSERT INTO tb_kendaraan (plat_nomor, jenis_kendaraan) VALUES ('$plat', '$jenis')");
            $id_kendaraan = mysqli_insert_id($this->db);
        }

        // 2. Insert ke tb_transaksi
        $query = "INSERT INTO tb_transaksi (id_kendaraan, waktu_masuk, status) 
                  VALUES ('$id_kendaraan', '$waktu_masuk', 'masuk')";
        return mysqli_query($this->db, $query);
    }
}