<?php

class User {
    private $db;

    public function __construct() {
        // Mengambil koneksi database global dari config.php
        global $conn; 
        $this->db = $conn;
    }

    // 1. Fungsi Login (Menggunakan tb_user)
    public function cekLogin($username, $password) {
        $u = mysqli_real_escape_string($this->db, $username);
        $p = mysqli_real_escape_string($this->db, $password);
        
        $query = "SELECT * FROM tb_user WHERE username = '$u' AND password = '$p'";
        $result = mysqli_query($this->db, $query);
        
        return mysqli_fetch_assoc($result);
    }

    // 2. Fungsi Ambil Data Parkir (Untuk Monitoring Dashboard)
    public function getAllParkir() {
        // Query JOIN agar data plat nomor dari tb_kendaraan muncul di dashboard
        $query = "SELECT t.*, k.plat_nomor, k.jenis_kendaraan 
                  FROM tb_transaksi t
                  JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                  WHERE t.status = 'masuk'
                  ORDER BY t.waktu_masuk DESC";
        return mysqli_query($this->db, $query);
    }

    // 3. FUNGSI TAMBAH KENDARAAN (Untuk memasukkan data ke dua tabel sekaligus)
    public function tambahKendaraanMasuk($data) {
        $plat = mysqli_real_escape_string($this->db, $data['plat_nomor']);
        $jenis = mysqli_real_escape_string($this->db, $data['jenis_kendaraan']);
        $waktu_masuk = date('Y-m-d H:i:s');

        // Pertama: Masukkan ke tabel kendaraan
        $q1 = "INSERT INTO tb_kendaraan (plat_nomor, jenis_kendaraan) VALUES ('$plat', '$jenis')";
        if (mysqli_query($this->db, $q1)) {
            $id_kendaraan = mysqli_insert_id($this->db);
            
            // Kedua: Masukkan ke tabel transaksi
            $q2 = "INSERT INTO tb_transaksi (id_kendaraan, waktu_masuk, status) VALUES ('$id_kendaraan', '$waktu_masuk', 'masuk')";
            return mysqli_query($this->db, $q2);
        }
        return false;
    }

    // 4. FUNGSI PROSES KELUAR
    public function prosesKeluar($id) {
        $id_parkir = mysqli_real_escape_string($this->db, $id);
        $waktu_keluar = date('Y-m-d H:i:s');
        
        // Update status menjadi keluar dan isi waktu keluar berdasarkan id_parkir
        $query = "UPDATE tb_transaksi SET 
                  status = 'keluar', 
                  waktu_keluar = '$waktu_keluar' 
                  WHERE id_parkir = '$id_parkir'";
        
        return mysqli_query($this->db, $query);
    }

    // 5. Update Data Kendaraan
    public function updateDataKendaraan($id, $data) {
        $id_k = mysqli_real_escape_string($this->db, $id);
        $plat = mysqli_real_escape_string($this->db, $data['plat_nomor']);
        $jenis = mysqli_real_escape_string($this->db, $data['jenis_kendaraan']);

        $query = "UPDATE tb_kendaraan SET 
                  plat_nomor = '$plat', 
                  jenis_kendaraan = '$jenis' 
                  WHERE id_kendaraan = '$id_k'";
        
        return mysqli_query($this->db, $query);
    }

    // --- FITUR MANAJEMEN USER ---

    // 6. Ambil Semua Data User
    public function getAllUser() {
        $query = "SELECT * FROM tb_user";
        return mysqli_query($this->db, $query);
    }

    // 7. Tambah User Baru (Disesuaikan untuk mendukung Login petugas)
    public function tambahUser($data) {
        $username = mysqli_real_escape_string($this->db, $data['username']);
        $password = mysqli_real_escape_string($this->db, $data['password']);
        $nama     = mysqli_real_escape_string($this->db, $data['nama_lengkap']);
        
        // Tambahan: Default role adalah petugas dan status_aktif adalah 1
        $query = "INSERT INTO tb_user (username, password, nama_lengkap, role, status_aktif) 
                  VALUES ('$username', '$password', '$nama', 'petugas', 1)";
        return mysqli_query($this->db, $query);
    }

    // 8. Update Data User
    public function updateUser($id, $data) {
        $username = mysqli_real_escape_string($this->db, $data['username']);
        $nama     = mysqli_real_escape_string($this->db, $data['nama_lengkap']);
        
        $query = "UPDATE tb_user SET username = '$username', nama_lengkap = '$nama' WHERE username = '$username'";
        return mysqli_query($this->db, $query);
    }

    // 9. Hapus User
    public function hapusUser($username) {
        $u = mysqli_real_escape_string($this->db, $username);
        $query = "DELETE FROM tb_user WHERE username = '$u'";
        return mysqli_query($this->db, $query);
    }

    // 10. Fungsi untuk mengambil semua riwayat kendaraan (tanpa filter 'masuk')
    public function getSemuaKendaraan() {
        $query = "SELECT t.*, k.plat_nomor, k.jenis_kendaraan 
                  FROM tb_transaksi t
                  JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                  ORDER BY t.waktu_masuk DESC";
        return mysqli_query($this->db, $query);
    }

    // 11. Fungsi untuk filter laporan berdasarkan tanggal
    public function getLaporan($tgl_mulai, $tgl_selesai) {
        // Menambahkan filter tanggal berdasarkan waktu_masuk
        $query = "SELECT t.*, k.plat_nomor, k.jenis_kendaraan 
                  FROM tb_transaksi t
                  JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                  WHERE DATE(t.waktu_masuk) BETWEEN '$tgl_mulai' AND '$tgl_selesai'
                  ORDER BY t.waktu_masuk DESC";
                  
        return mysqli_query($this->db, $query);
    }

    
}