<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

use App\Models\KaryawanModel;
use App\Models\PelangganModel;
use App\Models\UserModel;
use App\Models\TransaksiModel;
use App\Models\ProdukModel;
use Dompdf\Dompdf;
use Dompdf\Options;
class Admin extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('login');
        }
        if (session()->get('role') !== 'admin' && session()->get('role') !== 'superuser') {
            return redirect()->to('/')->with('error', 'Access denied');
        }
        $karyawanModel = new KaryawanModel();
        $userModel = new UserModel();
        $trxModel = new TransaksiModel();
        $produkModel = new ProdukModel();
        $karyawan = $karyawanModel->where('id_user', session()->get('id_user'))->first();

        $tTrx = $trxModel->countAll();
        $tUser = $userModel->countAll();
        $tProduk = $produkModel->countAll();

        return view('admin/index', [
            'nama' => $karyawan ? $karyawan['nama'] : 'Admin',
            'tUser' => $tUser,
            'tTrx' => $tTrx,
            'tProduk' => $tProduk,
            'title' => 'Dashboard',
            'pageTitle' => 'Dashboard Admin',
        ]);
    }
    public function transaksi()
    {
        $transaksiModel = new TransaksiModel();
        $pelangganModel = new PelangganModel();
        // $pelanggan = $pelangganModel->findAll();

        $trx = $transaksiModel->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan')
            ->select('transaksi.*, pelanggan.nama')
            ->orderBy('transaksi.waktu', 'DESC')
            ->findAll();

        $data = [
            // 'user' => $pelanggan,
            'title' => 'Transaksi',
            'pageTitle' => 'Daftar Transaksi',
            'transaksi' => $trx,
        ];

        return view('admin/transaksi/index', $data);
    }
    public function usersu()
    {
        $karyawanModel = new KaryawanModel();
        $userModel = new UserModel();

        $karyawanData = $karyawanModel->join('user', 'user.id_user = karyawan.id_user')
            ->select('karyawan.*, user.*')
            ->where('user.role', 'superuser')
            ->findAll();
        $data = [
            'user' => session()->get(),
            'title' => 'Data Superuser',
            'pageTitle' => 'Kelola Data Superuser',
            'superuser' => $karyawanData,
        ];
        return view('admin/users/superuser', $data);
    }
    public function usera()
    {
        $karyawanModel = new KaryawanModel();
        $userModel = new UserModel();

        $karyawanData = $karyawanModel->join('user', 'user.id_user = karyawan.id_user')
            ->select('karyawan.*, user.username, user.role')
            ->where('user.role', 'admin')
            ->findAll();
        $data = [
            'user' => session()->get(),
            'title' => 'Data Admin',
            'pageTitle' => 'Kelola Data Admin',
            'karyawan' => $karyawanData,
        ];
        return view('admin/users/admin', $data);
    }
    public function userp()
    {
        $pelangganModel = new PelangganModel();
        $pelangganData = $pelangganModel->join('user', 'user.id_user = pelanggan.id_user')
            ->select('pelanggan.*, user.*')
            ->findAll();
        // dd($pelangganData);
        $data = [
            'user' => session()->get(),
            'title' => 'Data Pelanggan',
            'pageTitle' => 'Kelola Data Pelanggan',
            'pelanggan' => $pelangganData,
        ];
        return view('admin/users/pelanggan', $data);
    }
    public function tambaha()
    {
        $data = [
            's' => '',
            'title' => 'Tambah Admin',
            'pageTitle' => 'Tambah Data',
        ];
        return view('admin/users/tambah', $data);
    }
    public function tambahp()
    {
        $data = [
            's' => 'selected',
            'title' => 'Tambah Admin',
            'pageTitle' => 'Tambah Data',
        ];
        return view('admin/users/tambah', $data);
    }
    public function tambahsu()
    {
        $data = [
            's' => 'selected',
            'title' => 'Tambah Superuser',
            'pageTitle' => 'Tambah Data',
        ];
        return view('admin/users/tambah', $data);
    }
    public function tambah()
    {
        $userModel = new UserModel();
        $karyawanModel = new KaryawanModel();
        $pelangganModel = new PelangganModel();
        // dd($this->request->getPost());

        $data = [
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => $this->request->getPost('role'),
        ];

        if ($userModel->insert($data)) {
            $id_user = $userModel->insertID();
            if ($data['role'] == 'admin' || $data['role'] == 'superuser') {
                $karyawanData = [
                    'id_user' => $id_user,
                    'nama' => $this->request->getPost('nama'),
                    'alamat' => $this->request->getPost('alamat'),
                    'no_hp' => $this->request->getPost('no_hp'),
                    'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
                ];
                $karyawanModel->insert($karyawanData);
                return redirect()->to('admin/user-a')->with('success', 'User berhasil ditambahkan');
            } else {
                $pelangganData = [
                    'id_user' => $id_user,
                    'nama' => $this->request->getPost('nama'),
                    'alamat' => $this->request->getPost('alamat'),
                    'no_hp' => $this->request->getPost('no_hp'),
                    'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
                ];
                $pelangganModel->insert($pelangganData);
                return redirect()->to('admin/user-p')->with('success', 'User berhasil ditambahkan');
            }
        } else {
            session()->setFlashdata('error', 'Gagal menambahkan user');
        }
    }
    public function editsu($id_user)
    {
        $userModel = new UserModel();
        $karyawanModel = new KaryawanModel();

        $user = $userModel->find($id_user);
        if (!$user) {
            return redirect()->to('admin/user-su')->with('error', 'User tidak ditemukan');
        }

        $karyawan = $karyawanModel->join('user', 'user.id_user = karyawan.id_user')
            ->where('karyawan.id_user', $id_user)
            ->select('karyawan.*, user.*')
            ->where('user.role', 'superuser')
            ->first();
        // dd($karyawan);
        if (!$karyawan) {
            return redirect()->to('admin/user-a')->with('error', 'Data tidak ditemukan');
        }

        $data = [
            'u' => $karyawan,
            'k' => $karyawan,
            'title' => 'Edit Admin',
            'pageTitle' => 'Edit Data',
            's' => '',
        ];
        return view('admin/users/edit', $data);
    }
    public function edita($id_user)
    {
        $userModel = new UserModel();
        $karyawanModel = new KaryawanModel();

        $user = $userModel->find($id_user);
        if (!$user) {
            return redirect()->to('admin/user-a')->with('error', 'User tidak ditemukan');
        }

        $karyawan = $karyawanModel->join('user', 'user.id_user = karyawan.id_user')
            ->where('karyawan.id_user', $id_user)
            ->select('karyawan.*, user.*')
            ->where('user.role', 'admin')
            ->first();
        // dd($karyawan);
        if (!$karyawan) {
            return redirect()->to('admin/user-a')->with('error', 'Data karyawan tidak ditemukan');
        }

        $data = [
            'u' => $karyawan,
            'k' => $karyawan,
            'title' => 'Edit Admin',
            'pageTitle' => 'Edit Data',
            's' => '',
        ];
        return view('admin/users/edit', $data);
    }
    public function editp($id_user)
    {
        $userModel = new UserModel();
        $pelangganModel = new PelangganModel();

        $user = $userModel->find($id_user);
        if (!$user) {
            return redirect()->to('admin/user-p')->with('error', 'User tidak ditemukan');
        }
        // dd($user);
        $pelanggan = $pelangganModel->join('user', 'user.id_user = pelanggan.id_user')
            ->where('pelanggan.id_user', $id_user)
            ->select('pelanggan.*, user.*')
            ->first();

        if (!$pelanggan) {
            return redirect()->to('admin/user-p')->with('error', 'Data pelanggan tidak ditemukan');
        }

        $data = [
            'u' => $pelanggan,
            'p' => $pelanggan,
            'title' => 'Edit Pelanggan',
            'pageTitle' => 'Edit Data',
            's' => 'selected',
        ];
        return view('admin/users/edit', $data);
    }
    public function update($id_user)
    {
        $userModel = new UserModel();
        $karyawanModel = new KaryawanModel();
        $pelangganModel = new PelangganModel();

        $data = [
            'username' => $this->request->getPost('username'),
            'role' => $this->request->getPost('role'),
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        if ($userModel->update($id_user, $data)) {
            if ($data['role'] == 'admin') {
                $karyawanData = [
                    'nama' => $this->request->getPost('nama'),
                    'alamat' => $this->request->getPost('alamat'),
                    'no_hp' => $this->request->getPost('no_hp'),
                    'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
                ];
                $karyawanModel->where('id_user', $id_user)->set($karyawanData)->update();
                return redirect()->to('admin/user-a')->with('success', 'User berhasil diperbarui');
            } elseif ($data['role'] == 'superuser') {
                $karyawanData = [
                    'nama' => $this->request->getPost('nama'),
                    'alamat' => $this->request->getPost('alamat'),
                    'no_hp' => $this->request->getPost('no_hp'),
                    'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
                ];
                $karyawanModel->where('id_user', $id_user)->set($karyawanData)->update();
                return redirect()->to('admin/user-su')->with('success', 'User berhasil diperbarui');
            } else {
                $pelangganData = [
                    'nama' => $this->request->getPost('nama'),
                    'alamat' => $this->request->getPost('alamat'),
                    'no_hp' => $this->request->getPost('no_hp'),
                    'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
                ];
                // dd($pelangganData);
                $pelangganModel->where('id_user', $id_user)->set($pelangganData)->update();
                return redirect()->to('admin/user-p')->with('success', 'User berhasil diperbarui');
            }
        } else {
            session()->setFlashdata('error', 'Gagal memperbarui user');
            return redirect()->back()->withInput();
        }
    }
    public function hapus($id_user)
    {
        $userModel = new UserModel();
        $karyawanModel = new KaryawanModel();
        $pelangganModel = new PelangganModel();

        $user = $userModel->find($id_user);
        if (!$user) {
            return redirect()->to('admin/user-a')->with('error', 'User tidak ditemukan');
        }

        if ($user['role'] == 'admin') {
            $karyawanModel->where('id_user', $id_user)->delete();
            $userModel->delete($id_user);
            return redirect()->to('admin/user-a')->with('success', 'User berhasil dihapus');
        } else {
            $pelangganModel->where('id_user', $id_user)->delete();
            $userModel->delete($id_user);
            return redirect()->to('admin/user-a')->with('success', 'User berhasil dihapus');
        }
    }
    public function laporan()
    {
        $trxModel = new TransaksiModel();
        $data = [
            'title' => 'Laporan Transaksi',
            'pageTitle' => 'Laporan Transaksi',
            'transaksi' => $trxModel->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan')
                ->select('transaksi.*, pelanggan.nama as nama_pelanggan')
                ->findAll(),
        ];
        return view('admin/laporan', $data);
    }
    public function cetakLaporan()
    {
        $tanggalRange = $this->request->getPost('tanggal');
        $status = $this->request->getPost('status');

        if (str_contains($tanggalRange, ' to ')) {
            [$start, $end] = explode(' to ', $tanggalRange);
        } else {
            $start = $end = $tanggalRange;
        }

        $startDate = date('Y-m-d', strtotime($start));
        $endDate = date('Y-m-d', strtotime($end));


        // dd([$startDate, $endDate], $this->request->getPost());

        $trxModel = new TransaksiModel();

        $trx = $trxModel->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan')
            ->select('transaksi.*, pelanggan.nama as nama_pelanggan')
            ->where('waktu >=', $startDate . ' 00:00:00')
            ->where('waktu <=', $endDate . ' 23:59:59');

        if ($status && $status !== 'semua') {
            $trx->where('status', $status);
        }

        $trx = $trx->findAll();
        // dd($trx);

        if (empty($trx)) {
            return redirect()->back()->with('error', 'Tidak ada data transaksi pada rentang tanggal tersebut.');
        }

        $filtered = array_filter($trx, function ($item) {
            return $item['status'] === 'settlement';
        });

        $total = array_sum(array_column($filtered, 'total'));

        $data = [
            'transaksi' => $trx,
            'total' => $total,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ];
        // dd($trx);
        $html = view('laporan', $data);
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('F4', 'landscape');
        $dompdf->render();

        $dompdf->stream('laporan-transaksi-' . $startDate . '-' . $endDate . '.pdf', ['Attachment' => false]);
    }

}
