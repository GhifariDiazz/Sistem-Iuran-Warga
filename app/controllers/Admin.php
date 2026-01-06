<?php

class Admin extends Controller
{
    private function ensureSession()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function onlyAdmin()
    {
        $this->ensureSession();
        if (!isset($_SESSION['login']) || $_SESSION['user']['role'] !== 'admin') {
            header("Location: " . BASEURL . "/auth/login");
            exit;
        }
    }

    // /admin → redirect ke halaman warga
    public function index()
    {
        $this->onlyAdmin();
        header("Location: " . BASEURL . "/admin/warga");
        exit;
    }

    // ======================================================================
    // 1. HALAMAN DATA WARGA
    // ======================================================================
    public function warga()
    {
        $this->onlyAdmin();

        $model = $this->model('WargaModel');

        $data['title'] = "Data Warga";
        $data['warga'] = $model->getAllWarga();

        $content = $this->view('admin/warga/index', $data, true);

        $this->view('layouts/admin', [
            'title' => $data['title'],
            'content' => $content
        ]);
    }

    // ======================================================================
    // 2. FORM TAMBAH WARGA
    // ======================================================================
    public function tambah()
    {
        $this->onlyAdmin();

        $content = $this->view('admin/warga/tambah', [], true);

        $this->view('layouts/admin', [
            'title' => "Tambah Warga",
            'content' => $content
        ]);
    }

    // SIMPAN
    public function simpan()
    {
        $this->onlyAdmin();

        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header("Location: " . BASEURL . "/admin/warga");
            exit;
        }

        $model = $this->model('WargaModel');

        $model->insertWarga(
            $_POST['no_rumah'],
            $_POST['nama_kepala_keluarga'],
            $_POST['status_aktif']
        );

        header("Location: " . BASEURL . "/admin/warga");
        exit;
    }

    // ======================================================================
    // 3. EDIT DATA
    // ======================================================================
    public function edit($id)
    {
        $this->onlyAdmin();

        $model = $this->model('WargaModel');

        $data['warga'] = $model->getById($id);
        $data['title'] = "Edit Data Warga";

        $content = $this->view('admin/warga/edit', $data, true);

        $this->view('layouts/admin', [
            'title' => $data['title'],
            'content' => $content
        ]);
    }

    // UPDATE DATA
    public function update()
    {
        $this->onlyAdmin();

        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header("Location: " . BASEURL . "/admin/warga");
            exit;
        }

        $model = $this->model('WargaModel');

        $model->updateWarga(
            $_POST['id_warga'],
            $_POST['no_rumah'],
            $_POST['nama_kepala_keluarga'],
            $_POST['status_aktif']
        );

        header("Location: " . BASEURL . "/admin/warga");
        exit;
    }

    // ======================================================================
    // 4. HAPUS DATA
    // ======================================================================
    public function hapus($id)
    {
        $this->onlyAdmin();

        $model = $this->model('WargaModel');
        $model->deleteWarga($id);

        header("Location: " . BASEURL . "/admin/warga");
        exit;
    }

    // ======================================================================
    // 5. HALAMAN TAGIHAN
    // ======================================================================
    public function tagihan()
    {
        $this->onlyAdmin();

        $pembayaranModel = $this->model('PembayaranModel');

        $data['title'] = "Tagihan Warga";
        $data['tagihan'] = $pembayaranModel->getAllTagihan();

        $content = $this->view('admin/tagihan/tagihan', $data, true);

        $this->view('layouts/admin', [
            'title' => $data['title'],
            'content' => $content
        ]);
    }

    // Halaman detail tagihan satu warga
    public function detailTagihan($id_warga)
{
    $this->onlyAdmin();

    if (!$id_warga) {
        header("Location: " . BASEURL . "/admin/tagihan");
        exit;
    }

    $tagihanModel = $this->model('TagihanModel');

    $data = [
        'title'   => 'Tagihan Warga',
        'tagihan' => $tagihanModel->getTagihanByWarga($id_warga),
        'warga'   => $tagihanModel->getWargaById($id_warga)
    ];

    $content = $this->view('admin/tagihan/detailTagihan', $data, true);

    $this->view('layouts/admin', [
        'title'   => $data['title'],
        'content' => $content
    ]);
}


    // ======================================================================
    // 6. FORM BUAT TAGIHAN BARU
    // ======================================================================
    public function buatTagihan()
    {
        $this->onlyAdmin();

        $wargaModel = $this->model('WargaModel');
        $iuranModel = $this->model('IuranModel');

        $data['title'] = "Buat Tagihan";
        $data['warga'] = $wargaModel->getAllWarga();
        $data['iuran'] = $iuranModel->getIuranAktif();

        $content = $this->view('admin/tagihan/buatTagihan', $data, true);

        $this->view('layouts/admin', [
            'title' => $data['title'],
            'content' => $content
        ]);
    }

    // SIMPAN TAGIHAN
    public function simpanTagihan()
    {
        $this->onlyAdmin();

        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header("Location: " . BASEURL . "/admin/buatTagihan");
            exit;
        }

        $pembayaranModel = $this->model('PembayaranModel');

        // Jika pilihan "untuk semua warga", buat tagihan otomatis
        if ($_POST['pilihan'] === 'semua_warga') {
            $count = $pembayaranModel->buatTagihanOtomatisUntukSemuaWarga();
            $_SESSION['pesan'] = "Tagihan berhasil dibuat untuk $count warga!";
        } else {
            // Jika pilihan manual per warga
            $id_warga = $_POST['id_warga'];
            $id_iuran = $_POST['id_iuran'];
            
            // Cek apakah tagihan sudah ada
            $cek = $pembayaranModel->cekTagihanSudahAda($id_warga, $id_iuran);
            
            if ($cek) {
                $_SESSION['pesan_error'] = "Tagihan ini sudah ada untuk warga ini!";
            } else {
                // Ambil jumlah iuran
                $iuranModel = $this->model('IuranModel');
                $iuran_data = $iuranModel->getById($id_iuran);
                
                if ($pembayaranModel->insertPembayaran(
                    $id_warga,
                    $id_iuran,
                    $iuran_data['jumlah'],
                    'Belum Bayar'
                )) {
                    $_SESSION['pesan'] = "Tagihan berhasil dibuat!";
                } else {
                    $_SESSION['pesan_error'] = "Gagal membuat tagihan!";
                }
            }
        }

        header("Location: " . BASEURL . "/admin/tagihan");
        exit;
    }

    // ======================================================================
    // 7. HALAMAN KELOLA IURAN
    // ======================================================================
    public function iuran()
    {
        $this->onlyAdmin();

        $iuranModel = $this->model('IuranModel');

        $data['title'] = "Kelola Iuran";
        $data['iuran'] = $iuranModel->getAllIuran();

        $content = $this->view('admin/iuran/index', $data, true);

        $this->view('layouts/admin', [
            'title' => $data['title'],
            'content' => $content
        ]);
    }

    // FORM TAMBAH IURAN
    public function tambahIuran()
    {
        $this->onlyAdmin();

        $data['title'] = "Tambah Iuran";
        $content = $this->view('admin/iuran/tambah', $data, true);

        $this->view('layouts/admin', [
            'title' => $data['title'],
            'content' => $content
        ]);
    }

    // SIMPAN IURAN
    public function simpanIuran()
    {
        $this->onlyAdmin();

        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header("Location: " . BASEURL . "/admin/iuran");
            exit;
        }

        $iuranModel = $this->model('IuranModel');

        $iuranModel->insertIuran(
            $_POST['nama_iuran'],
            $_POST['jumlah'],
            $_POST['status'] ?? 'Aktif'
        );

        $_SESSION['pesan'] = "Iuran berhasil ditambahkan!";
        header("Location: " . BASEURL . "/admin/iuran");
        exit;
    }

    // FORM EDIT IURAN
    public function editIuran($id)
    {
        $this->onlyAdmin();

        $iuranModel = $this->model('IuranModel');

        $data['title'] = "Edit Iuran";
        $data['iuran'] = $iuranModel->getById($id);

        $content = $this->view('admin/iuran/edit', $data, true);

        $this->view('layouts/admin', [
            'title' => $data['title'],
            'content' => $content
        ]);
    }

    // UPDATE IURAN
    public function updateIuran()
    {
        $this->onlyAdmin();

        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header("Location: " . BASEURL . "/admin/iuran");
            exit;
        }

        $iuranModel = $this->model('IuranModel');

        $iuranModel->updateIuran(
            $_POST['id_iuran'],
            $_POST['nama_iuran'],
            $_POST['jumlah'],
            $_POST['status']
        );

        $_SESSION['pesan'] = "Iuran berhasil diperbarui!";
        header("Location: " . BASEURL . "/admin/iuran");
        exit;
    }

    // HAPUS IURAN
    public function hapusIuran($id)
    {
        $this->onlyAdmin();

        $iuranModel = $this->model('IuranModel');
        $iuranModel->deleteIuran($id);

        $_SESSION['pesan'] = "Iuran berhasil dihapus!";
        header("Location: " . BASEURL . "/admin/iuran");
        exit;
    }

    // ======================================================================
    // 8. LAPORAN - Tampilan dan Export
    // ======================================================================
    public function laporan()
    {
        $this->onlyAdmin();

        $pembayaranModel = $this->model('PembayaranModel');

        // Ringkasan (sesuai data yang digunakan di dashboard admin)
        $summary = $pembayaranModel->getSummaryAll();
        $latest = $pembayaranModel->getLatestPayments(20);

        $data['title'] = "Laporan Iuran";
        $data['total_warga'] = $summary['total_warga'] ?? 0;
        $data['total_masuk'] = $summary['total_masuk'] ?? 0;
        $data['tunggakan'] = $summary['tunggakan'] ?? 0;
        $data['transaksi'] = $summary['total_transaksi'] ?? 0;
        $data['latest'] = $latest;

        $content = $this->view('admin/laporan', $data, true);

        $this->view('layouts/admin', [
            'title' => $data['title'],
            'content' => $content
        ]);
    }

    public function exportLaporan()
    {
        $this->onlyAdmin();

        $pembayaranModel = $this->model('PembayaranModel');
        $data['laporan'] = $pembayaranModel->getAllTagihan();

        // Render HTML for PDF (shared clean layout)
        $html = $this->view('admin/laporan_pdf', $data, true);

        // Try server-side PDF via Dompdf if available
        $vendor = dirname(__DIR__, 2) . '/vendor/autoload.php';
        if (file_exists($vendor)) {
            require_once $vendor;
            if (class_exists('Dompdf\\Dompdf')) {
                $dompdf = new \Dompdf\Dompdf();
                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();
                $dompdf->stream('laporan_iuran.pdf', ["Attachment" => 1]);
                exit;
            }
        }

        // Fallback: render print-friendly HTML so user can Save as PDF from browser
        echo $html;
        exit;
    }

}
