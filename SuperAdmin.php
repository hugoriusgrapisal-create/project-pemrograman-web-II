<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\TokoModel;
use App\Models\UserModel;
use App\Models\BarangModel;
use App\Models\NotaModel;
use App\Models\PelangganModel;
use App\Models\KasirModel;
use App\Models\ErrorLogModel;
use App\Models\SubscriptionModel;

class SuperAdmin extends BaseController
{
    protected $tokoModel, $userModel, $barangModel, $notaModel, $pelangganModel, $kasirModel;

    public function __construct()
    {
        $this->tokoModel      = new TokoModel();
        $this->userModel      = new UserModel();
        $this->barangModel    = new BarangModel();
        $this->notaModel      = new NotaModel();
        $this->pelangganModel = new PelangganModel();
        $this->kasirModel     = new KasirModel();
    }

    // ============================================
    // DASHBOARD GLOBAL
    // ============================================
    public function dashboard()
    {
        $db = \Config\Database::connect();

        $totalToko       = $this->tokoModel->countAll();
        $totalUser       = $this->userModel->where('role !=', 'super_admin')->countAllResults();
        $totalTransaksi  = $this->notaModel->countAll();
        $totalPendapatan = $db->query("SELECT COALESCE(SUM(total_akhir),0) AS total FROM nota")->getRow()->total;

        $statistikToko = $db->query("
            SELECT 
                t.id_toko, t.nama_toko, t.alamat_toko, t.telpon_toko,
                COUNT(DISTINCT n.no_nota) AS jumlah_nota,
                COALESCE(SUM(n.total_akhir), 0) AS total_pendapatan,
                (SELECT COUNT(*) FROM users u WHERE u.id_toko = t.id_toko) AS jumlah_user
            FROM toko t
            LEFT JOIN nota n ON n.id_toko = t.id_toko
            GROUP BY t.id_toko, t.nama_toko, t.alamat_toko, t.telpon_toko
            ORDER BY total_pendapatan DESC
        ")->getResultArray();

        $grafik = $db->query("
            SELECT DATE(tanggal) AS tgl, COUNT(*) AS jml, COALESCE(SUM(total_akhir),0) AS total
            FROM nota 
            WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            GROUP BY DATE(tanggal)
            ORDER BY tgl ASC
        ")->getResultArray();

        $chartLabels = [];
        $chartData   = [];
        for ($i = 29; $i >= 0; $i--) {
            $tgl = date('Y-m-d', strtotime("-$i day"));
            $chartLabels[] = date('d/m', strtotime($tgl));
            $found = array_values(array_filter($grafik, fn($g) => $g['tgl'] === $tgl));
            $chartData[] = $found ? (float) $found[0]['total'] : 0;
        }

        $subModel = new SubscriptionModel();
        $expiringSubs = $subModel->getExpiring(7);

        return view('super/dashboard', [
            'title'           => 'Dashboard',
            'totalToko'       => $totalToko,
            'totalUser'       => $totalUser,
            'totalTransaksi'  => $totalTransaksi,
            'totalPendapatan' => $totalPendapatan,
            'statistikToko'   => $statistikToko,
            'chartLabels'     => $chartLabels,
            'chartData'       => $chartData,
            'expiringSubs'    => $expiringSubs,
        ]);
    }

    // ============================================
    // MONITORING GLOBAL
    // ============================================
    public function monitoring()
    {
        $db = \Config\Database::connect();

        $nota = $db->query("
            SELECT n.*, t.nama_toko, p.nama_pelanggan, k.nama_kasir
            FROM nota n
            JOIN toko t ON t.id_toko = n.id_toko
            JOIN pelanggan p ON p.id_pelanggan = n.id_pelanggan
            JOIN kasir k ON k.id_kasir = n.id_kasir
            ORDER BY n.tanggal DESC, n.no_nota DESC
            LIMIT 50
        ")->getResultArray();

        $barangTerjual = $db->query("
            SELECT t.nama_toko, b.nama_barang, SUM(d.qty) AS total_qty, SUM(d.total) AS total_rp
            FROM detail_nota d
            JOIN nota n ON n.no_nota = d.no_nota
            JOIN toko t ON t.id_toko = n.id_toko
            JOIN barang b ON b.id_barang = d.id_barang
            GROUP BY t.id_toko, t.nama_toko, b.id_barang, b.nama_barang
            ORDER BY total_qty DESC
            LIMIT 20
        ")->getResultArray();

        return view('super/monitoring', [
            'title'         => 'Monitoring Global',
            'nota'          => $nota,
            'barangTerjual' => $barangTerjual,
        ]);
    }
    // ============================================
    // KELOLA TOKO
    // ============================================
    public function toko()
    {
        $db = \Config\Database::connect();
        $data = $db->query("
            SELECT t.*, 
                   (SELECT COUNT(*) FROM users u WHERE u.id_toko = t.id_toko) AS jumlah_user,
                   (SELECT COUNT(*) FROM nota n WHERE n.id_toko = t.id_toko) AS jumlah_nota
            FROM toko t
            ORDER BY t.id_toko DESC
        ")->getResultArray();

        return view('super/toko/index', [
            'title' => 'Kelola Toko',
            'toko'  => $data,
        ]);
    }

    public function createToko()
    {
        return view('super/toko/create', ['title' => 'Tambah Toko']);
    }

    public function storeToko()
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $nama_toko    = $this->request->getPost('nama_toko');
            $alamat_toko  = $this->request->getPost('alamat_toko');
            $telpon_toko  = $this->request->getPost('telpon_toko');
            $username     = $this->request->getPost('username');
            $password     = $this->request->getPost('password');
            $nama_admin   = $this->request->getPost('nama_admin');

            if (empty($username) || empty($password) || empty($nama_admin)) {
                throw new \Exception('Data akun admin toko wajib diisi');
            }
            if (strlen($password) < 6) {
                throw new \Exception('Password minimal 6 karakter');
            }
            if ($this->userModel->isUsernameExists($username)) {
                throw new \Exception('Username "' . $username . '" sudah dipakai.');
            }

            $id_toko = $this->tokoModel->generateId();
            $this->tokoModel->insert([
                'id_toko'      => $id_toko,
                'nama_toko'    => $nama_toko,
                'alamat_toko'  => $alamat_toko,
                'telpon_toko'  => $telpon_toko,
            ]);

            $this->userModel->insert([
                'username' => $username,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'nama'     => $nama_admin,
                'role'     => 'admin_toko',
                'id_toko'  => $id_toko,
            ]);

            $subModel = new SubscriptionModel();
            $subModel->insert([
                'id_toko'          => $id_toko,
                'paket'            => 'basic',
                'tanggal_mulai'    => date('Y-m-d'),
                'tanggal_berakhir' => date('Y-m-d', strtotime('+3 months')),
                'harga'            => 100000,
                'status'           => 'aktif',
            ]);

            $db->transComplete();

            session()->setFlashdata('toko_baru', [
                'id_toko'    => $id_toko,
                'nama_toko'  => $nama_toko,
                'username'   => $username,
                'password'   => $password,
                'nama_admin' => $nama_admin,
            ]);

            return redirect()->to('/super/toko/success');

        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function tokoSuccess()
    {
        if (!session()->getFlashdata('toko_baru')) {
            return redirect()->to('/super/toko');
        }
        return view('super/toko/success', ['title' => 'Toko Berhasil Dibuat']);
    }

    public function editToko($id)
    {
        $toko = $this->tokoModel->find($id);
        if (!$toko) {
            return redirect()->to('/super/toko')->with('error', 'Toko tidak ditemukan');
        }
        return view('super/toko/edit', [
            'title' => 'Edit Toko',
            'toko'  => $toko,
        ]);
    }

    public function updateToko($id)
    {
        $this->tokoModel->update($id, [
            'nama_toko'    => $this->request->getPost('nama_toko'),
            'alamat_toko'  => $this->request->getPost('alamat_toko'),
            'telpon_toko'  => $this->request->getPost('telpon_toko'),
        ]);
        return redirect()->to('/super/toko')->with('success', 'Toko berhasil diupdate');
    }

    public function deleteToko($id)
    {
        try {
            $this->tokoModel->delete($id);
            return redirect()->to('/super/toko')->with('success', 'Toko berhasil dihapus');
        } catch (\Throwable $e) {
            return redirect()->to('/super/toko')->with('error', 'Toko tidak bisa dihapus karena masih dipakai.');
        }
    }
    // ============================================
    // KELOLA USER
    // ============================================
    public function user()
    {
        $db = \Config\Database::connect();
        $data = $db->query("
            SELECT u.*, t.nama_toko
            FROM users u
            LEFT JOIN toko t ON t.id_toko = u.id_toko
            WHERE u.role != 'super_admin'
            ORDER BY u.id_user DESC
        ")->getResultArray();

        return view('super/user/index', [
            'title' => 'Kelola User',
            'users' => $data,
        ]);
    }

    public function createUser()
    {
        return view('super/user/create', [
            'title' => 'Tambah User',
            'toko'  => $this->tokoModel->findAll(),
        ]);
    }

    public function storeUser()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $role     = $this->request->getPost('role');
        $id_toko  = $role === 'super_admin' ? null : $this->request->getPost('id_toko');

        if ($this->userModel->isUsernameExists($username)) {
            return redirect()->back()->withInput()->with('error', 'Username sudah dipakai');
        }
        if ($role !== 'super_admin' && empty($id_toko)) {
            return redirect()->back()->withInput()->with('error', 'Pilih toko untuk role ini');
        }

        $this->userModel->save([
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'nama'     => $this->request->getPost('nama'),
            'role'     => $role,
            'id_toko'  => $id_toko,
        ]);

        return redirect()->to('/super/user')->with('success', 'User berhasil ditambahkan');
    }

    public function editUser($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/super/user')->with('error', 'User tidak ditemukan');
        }
        return view('super/user/edit', [
            'title' => 'Edit User',
            'user'  => $user,
            'toko'  => $this->tokoModel->findAll(),
        ]);
    }

    public function updateUser($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/super/user')->with('error', 'User tidak ditemukan');
        }

        $username = $this->request->getPost('username');
        $role     = $this->request->getPost('role');
        $id_toko  = $role === 'super_admin' ? null : $this->request->getPost('id_toko');

        if ($this->userModel->isUsernameExists($username, $id)) {
            return redirect()->back()->withInput()->with('error', 'Username sudah dipakai');
        }

        $updateData = [
            'username' => $username,
            'nama'     => $this->request->getPost('nama'),
            'role'     => $role,
            'id_toko'  => $id_toko,
        ];

        $newPass = $this->request->getPost('password');
        if (!empty($newPass)) {
            $updateData['password'] = password_hash($newPass, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $updateData);
        return redirect()->to('/super/user')->with('success', 'User berhasil diupdate');
    }

    public function deleteUser($id)
    {
        $user = $this->userModel->find($id);
        if ($user && $user['role'] === 'super_admin') {
            return redirect()->to('/super/user')->with('error', 'Super Admin tidak bisa dihapus');
        }
        $this->userModel->delete($id);
        return redirect()->to('/super/user')->with('success', 'User berhasil dihapus');
    }
    // ============================================
    // ERROR LOGS
    // ============================================
    public function errors()
    {
        $errorModel = new ErrorLogModel();
        $db = \Config\Database::connect();

        $filterToko     = $this->request->getGet('toko');
        $filterResolved = $this->request->getGet('resolved');

        $builder = $db->table('error_logs e')
                      ->select('e.*, t.nama_toko')
                      ->join('toko t', 't.id_toko = e.id_toko', 'left')
                      ->orderBy('e.created_at', 'DESC');

        if ($filterToko) {
            $builder->where('e.id_toko', $filterToko);
        }
        if ($filterResolved !== null && $filterResolved !== '') {
            $builder->where('e.is_resolved', (int) $filterResolved);
        }

        $errors = $builder->limit(100)->get()->getResultArray();

        return view('super/errors/index', [
            'title'          => 'Error Logs',
            'errors'         => $errors,
            'tokoList'       => $this->tokoModel->findAll(),
            'filterToko'     => $filterToko,
            'filterResolved' => $filterResolved,
            'unresolved'     => $errorModel->getUnresolvedCount(),
        ]);
    }

    public function errorDetail($id)
    {
        $db = \Config\Database::connect();
        $error = $db->table('error_logs e')
                    ->select('e.*, t.nama_toko')
                    ->join('toko t', 't.id_toko = e.id_toko', 'left')
                    ->where('e.id', $id)
                    ->get()->getRowArray();

        if (!$error) {
            return redirect()->to('/super/errors')->with('error', 'Error log tidak ditemukan');
        }

        return view('super/errors/detail', [
            'title' => 'Detail Error',
            'error' => $error,
        ]);
    }

    public function errorResolve($id)
    {
        $errorModel = new ErrorLogModel();
        $errorModel->markResolved($id, session()->get('id_user'));
        return redirect()->to('/super/errors')->with('success', 'Error ditandai sudah diperbaiki');
    }

    // ============================================
    // SUBSCRIPTION
    // ============================================
    public function subscription()
    {
        $db = \Config\Database::connect();

        $subs = $db->query("
            SELECT s.*, t.nama_toko, t.alamat_toko,
                   DATEDIFF(s.tanggal_berakhir, CURDATE()) AS days_left
            FROM subscriptions s
            JOIN toko t ON t.id_toko = s.id_toko
            ORDER BY s.tanggal_berakhir ASC
        ")->getResultArray();

        return view('super/subscription/index', [
            'title' => 'Kelola Kontrak',
            'subs'  => $subs,
        ]);
    }

    public function extendSubscription($id_toko)
    {
        $toko = $this->tokoModel->find($id_toko);
        if (!$toko) {
            return redirect()->to('/super/subscription')->with('error', 'Toko tidak ditemukan');
        }

        $subModel = new SubscriptionModel();
        $sub = $subModel->getByToko($id_toko);

        return view('super/subscription/extend', [
            'title' => 'Perpanjang Kontrak',
            'toko'  => $toko,
            'sub'   => $sub,
        ]);
    }

    public function processExtendSubscription($id_toko)
    {
        $subModel = new SubscriptionModel();

        $months = (int) $this->request->getPost('bulan');
        $paket  = $this->request->getPost('paket');
        $harga  = (float) $this->request->getPost('harga');

        if ($months < 1) {
            return redirect()->back()->with('error', 'Bulan harus lebih dari 0');
        }

        $subModel->extend($id_toko, $months, $paket, $harga);

        return redirect()->to('/super/subscription')->with('success',
            'Kontrak ' . $id_toko . ' berhasil diperpanjang ' . $months . ' bulan'
        );
    }

    // ============================================
    // PENGATURAN & BANTUAN
    // ============================================
    public function pengaturan()
    {
        return view('super/pengaturan', ['title' => 'Pengaturan']);
    }

    public function bantuan()
    {
        return view('super/bantuan', ['title' => 'Bantuan']);
    }
}