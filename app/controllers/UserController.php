<?php

class UserController extends Controller {

    // --- 1. CONSTRUCTOR (Hanya boleh ada satu di sini) ---
    public function __construct() {
        if (session_status() == PHP_SESSION_NONE) session_start();

        // Pastikan session role benar-benar ada dan dia adalah admin
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            echo "<script>
                    alert('Sesi berakhir atau Anda bukan Admin! Silakan login kembali.'); 
                    window.location='".BASE_URL."AuthController/logout';
                  </script>";
            exit;
        }
    }

    // --- 2. HALAMAN UTAMA DASHBOARD ---
    public function index() {
        $userModel = $this->model('User');
        
        // Ambil data dari model
        $parkir = $userModel->getAllParkir();

        // Mengirim data ke view dengan key 'parkir' agar mudah dipanggil di dashboard
        $this->view('admin/dashboard', [
            'title' => 'Dashboard',
            'parkir' => $parkir
        ]);
    }

    // --- 3. FUNGSI TAMBAH (Create data kendaraan masuk) ---
    public function tambah() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'plat_nomor' => $_POST['plat_nomor'],
                'jenis_kendaraan' => $_POST['jenis_kendaraan']
            ];

            // Panggil model untuk simpan data
            if ($this->model('User')->tambahKendaraanMasuk($data)) {
                header('Location: ' . BASE_URL . 'admin');
                exit;
            }
        }
    }

    // --- 4. FUNGSI PROSES KELUAR ---
    public function keluar($id) {
        // Memanggil fungsi prosesKeluar di Model User
        if ($this->model('User')->prosesKeluar($id)) {
            // Setelah berhasil update, arahkan kembali ke dashboard admin
            header('Location: ' . BASE_URL . 'admin');
            exit;
        } else {
            // Jika gagal, tampilkan halaman transaksi sebagai fallback
            $data['title'] = 'Transaksi'; 
            $this->view('layout/header', $data);
            $this->view('admin/transaksi', $data); 
            $this->view('layout/footer');
        }
    }

    // --- 5. DATA KENDARAAN ---
    public function kendaraan() {
        $data['title'] = 'Data Kendaraan';
        
        // Mengambil data dari model agar riwayat muncul semua
        $data['kendaraan'] = $this->model('User')->getSemuaKendaraan(); 

        $this->view('layout/header', $data);
        $this->view('admin/kendaraan', $data); 
        $this->view('layout/footer');
    }

    // --- 6. UPDATE DATA KENDARAAN ---
    public function updateKendaraan() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $updateData = [
                'plat_nomor' => $_POST['plat_nomor'],
                'jenis_kendaraan' => $_POST['jenis_kendaraan']
            ];

            // Panggil model untuk update
            if ($this->model('User')->updateDataKendaraan($id, $updateData)) {
                // Jika berhasil, balikkan ke halaman daftar kendaraan
                header('Location: ' . BASE_URL . 'UserController/kendaraan');
                exit;
            }
        }
    }

    // --- 7. LAPORAN ---
    public function laporan() {
        $data['title'] = 'Laporan';
        
        // Logika Filter Tanggal
        $tgl_mulai = $_GET['tgl_mulai'] ?? date('Y-m-01');
        $tgl_selesai = $_GET['tgl_selesai'] ?? date('Y-m-d');

        // Memastikan fungsi getLaporan dipanggil dari model
        $data['transaksi'] = $this->model('User')->getLaporan($tgl_mulai, $tgl_selesai);

        $this->view('layout/header', $data);
        $this->view('admin/laporan', $data); 
        $this->view('layout/footer');
    }

    // --- 8. TRANSAKSI ---
    public function transaksi() {
        $data['title'] = 'Transaksi';
        // Ambil data transaksi dari model
        $data['transaksi'] = $this->model('User')->getSemuaKendaraan();
        
        $this->view('layout/header', $data);
        $this->view('admin/transaksi', $data);
        $this->view('layout/footer');
    }

    // --- 9. PENGATURAN ---
    public function pengaturan() {
        $data['title'] = 'Pengaturan';
        
        $this->view('layout/header', $data);
        $this->view('admin/pengaturan', $data); 
        $this->view('layout/footer');
    }

    // --- 10. DETAIL KENDARAAN (id_parkir) ---
    public function detail($id) {
        // Menggunakan koneksi mysqli
        $conn = mysqli_connect('localhost', 'root', '', 'aplikasi_parkir');
        
        // Ambil data detail kendaraan & transaksi berdasarkan id_parkir
        $query = "SELECT t.*, k.plat_nomor, k.jenis_kendaraan 
                  FROM tb_transaksi t 
                  JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan 
                  WHERE t.id_parkir = '$id'";
        
        $result = mysqli_query($conn, $query);
        $data['parkir'] = mysqli_fetch_assoc($result);
        $data['title'] = 'Detail Parkir';

        // Kirim data ke view detail
        $this->view('admin/detail_parkir', $data);
    }
}