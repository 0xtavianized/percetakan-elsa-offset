<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\ProdukModel;
use App\Models\KeranjangModel;
use App\Models\PelangganModel;
use App\Models\TransaksiModel;
use App\Models\UserModel;
use DateTime;

use Midtrans\Config;
use Midtrans\Snap;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Pelanggan extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Home',
            'pageTitle' => 'Selamat Datang di Toko Kami',
        ];
        return view('pelanggan/index', $data);
    }
    public function kategori()
    {
        $kategoriModel = new KategoriModel();
        $kategori = $kategoriModel->findAll();
        $data = [
            'title' => 'Kategori',
            'pageTitle' => 'Daftar Kategori',
            'kategori' => $kategori,
        ];
        return view('pelanggan/kategori', $data);
    }
    public function kategoriDetail($id_kategori)
    {
        $kategoriModel = new KategoriModel();
        $produkModel = new ProdukModel();

        $kategori = $kategoriModel->find($id_kategori);
        if (!$kategori) {
            return redirect()->to(base_url('kategori'))->with('error', 'Kategori tidak ditemukan.');
        }

        $produk = $produkModel->where('id_kategori', $id_kategori)
            ->where('status', '1')
            ->findAll();
        // dd($produk, $kategori);
        $data = [
            'title' => 'Kategori: ' . $kategori['nama'],
            'pageTitle' => 'Daftar Produk Dengan Kategori: ' . $kategori['nama'],
            'kategori' => $kategori,
            'produk' => $produk,
        ];
        return view('pelanggan/kategori_detail', $data);
    }
    public function produk()
    {
        $kategoriModel = new KategoriModel();

        $kat = $kategoriModel->join('produk', 'kategori.id_kategori = produk.id_kategori', 'right')
            ->select('produk.*, kategori.nama as namaK, kategori.id_kategori, kategori.satuan')
            ->where('produk.status', '1')
            ->findAll();
        // dd($kat);
        $data = [
            'title' => 'Produk',
            'pageTitle' => 'Daftar Produk',
            'produk' => $kat,
        ];
        return view('pelanggan/produk', $data);
    }
    public function keranjang()
    {
        $keranjangModel = new KeranjangModel();
        $pelangganModel = new PelangganModel();
        $transaksiModel = new TransaksiModel();

        $pelanggan = $pelangganModel->where('id_user', session()->get('id_user'))->first();

        if (!$pelanggan) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu.');
        }

        $keranjang = $keranjangModel
            ->join('produk', 'keranjang.id_produk = produk.id_produk')
            ->join('kategori', 'produk.id_kategori = kategori.id_kategori')
            ->select('keranjang.*, produk.nama as namaP, produk.harga as harga, kategori.satuan, kategori.nama as namaK')
            ->where('produk.status', '1')
            ->where('id_pelanggan', $pelanggan['id_pelanggan'])
            ->findAll();

        $total = 0;
        foreach ($keranjang as &$item) {
            $item['subtotal'] = $item['harga'] * $item['qty'];
            $total += $item['subtotal'];
        }
        unset($item);

        $diskon = 0;

        $jumlahOrder = $transaksiModel->where('id_pelanggan', $pelanggan['id_pelanggan'])->countAllResults();

        $pembelian = $keranjangModel->join('produk', 'produk.id_produk = keranjang.id_produk')
            ->select('produk.harga, keranjang.*')
            ->where('id_pelanggan', $pelanggan['id_pelanggan'])
            ->findAll();

        $totalPembelian = 0;
        foreach ($pembelian as $item) {
            $totalPembelian += $item['harga'] * $item['qty'];
        }

        if ($jumlahOrder > 10 || $totalPembelian > 200000) {
            $diskon = $total * 0.15;
        }

        $totalFix = $total - $diskon;

        $date = date('YmdHis');
        $idTrx = 'TRX-' . $date . rand();
        if (!empty($keranjang)) {
            midtrans_config();

            $pelangganModel = new PelangganModel();
            $pelanggan = $pelangganModel->where('id_user', session()->get('id_user'))->first();

            $item_details = [];
            foreach ($keranjang as $item) {
                $item_details[] = [
                    'id' => $item['id_produk'],
                    'price' => (int) $item['harga'],
                    'quantity' => (int) $item['qty'],
                    'name' => $item['namaP'],
                    'category' => $item['namaK'],
                ];
            }

            if ($diskon > 0) {
                $item_details[] = [
                    'id' => 'DISKON15',
                    'price' => -1 * (int) $diskon,
                    'quantity' => 1,
                    'name' => 'Diskon 15%',
                    'category' => 'Diskon'
                ];
            }

            $params = [
                'transaction_details' => [
                    'order_id' => $idTrx,
                    'gross_amount' => $totalFix ?? 1,
                ],
                'item_details' => $item_details,
                'customer_details' => [
                    'first_name' => $pelanggan['nama'],
                    'phone' => $pelanggan['no_hp'],
                ],
            ];

            $snapToken = Snap::getSnapToken($params);
        }

        $data = [
            'title' => 'Keranjang',
            'pageTitle' => 'Keranjang Belanja',
            'pelanggan' => $pelanggan,
            'subtotal' => $total,
            'keranjang' => $keranjang,
            'diskon' => $diskon,
            'total' => $total,
            'totalFix' => $totalFix
        ];
        if (isset($snapToken)) {
            $data['snapToken'] = $snapToken;
        }
        return view('pelanggan/keranjang', $data);
    }
    public function tambahCart()
    {
        $id_produk = $this->request->getVar('id_produk');
        $qty = $this->request->getVar('qty');

        $keranjangModel = new KeranjangModel();
        $pelangganModel = new PelangganModel();

        $pelanggan = $pelangganModel->where('id_user', session()->get('id_user'))->first();

        // dd($pelanggan, $id_produk, $qty);
        if (!$id_produk || !$qty) {
            return redirect()->back()->with('error', 'ID Produk dan Jumlah harus diisi.');
        }

        $data = [
            'id_pelanggan' => $pelanggan['id_pelanggan'],
            'id_produk' => $id_produk,
            'qty' => $qty,
        ];

        $desain = $this->request->getFile('desain');
        if ($desain && $desain->isValid() && !$desain->hasMoved()) {
            $nama = $desain->getRandomName();
            $desain->move('dist/desain/', $nama);
            $data['desain'] = $nama;
        }

        // dd($data);
        if ($keranjangModel->insert($data)) {
            return redirect()->to(base_url('keranjang'))->with('success', 'Produk berhasil ditambahkan ke keranjang.');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan produk ke keranjang.');
        }
    }
    public function editCart($id_keranjang)
    {
        $keranjangModel = new KeranjangModel();
        $pelangganModel = new PelangganModel();
        $pelanggan = $pelangganModel->where('id_user', session()->get('id_user'))->first();

        if (!$pelanggan) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu.');
        }
        $keranjang = $keranjangModel->find($id_keranjang);

        $qty = $this->request->getPost('qty');
        // $id_keranjang = $this->request->getPost('id_keranjang');

        if (!$qty) {
            return redirect()->back()->with('error', 'Jumlah harus diisi.');
        }

        $data = [
            'qty' => $qty,
        ];
        $desain = $this->request->getFile('desain');
        if ($desain && $desain->isValid() && !$desain->hasMoved()) {
            if ($keranjang['desain'] != null) {
                unlink('dist/desain/' . $keranjang['desain']);
            }
            $desainName = $desain->getRandomName();
            $desain->move('dist/desain/', $desainName);
            $data['desain'] = $desainName;
        }
        // dd($data, $keranjang);
        if ($keranjangModel->update($id_keranjang, $data)) {
            return redirect()->to(base_url('keranjang'))->with('success', 'Keranjang berhasil diperbarui.');
        } else {
            return redirect()->back()->with('error', 'Gagal memperbarui keranjang.');
        }
    }
    public function hapusCart($id_keranjang)
    {
        $keranjangModel = new KeranjangModel();
        $pelangganModel = new PelangganModel();
        $pelanggan = $pelangganModel->where('id_user', session()->get('id_user'))->first();
        $keranjang = $keranjangModel->find($id_keranjang);

        if (!$pelanggan) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu.');
        }

        if ($keranjangModel->delete($id_keranjang)) {
            return redirect()->to(base_url('keranjang'))->with('success', 'Produk berhasil dihapus dari keranjang.');
        } else {
            return redirect()->back()->with('error', 'Gagal menghapus produk dari keranjang.');
        }
    }
    public function profil()
    {
        $pelangganModel = new PelangganModel();
        $pelanggan = $pelangganModel->join('user', 'pelanggan.id_user = user.id_user')
            ->select('pelanggan.*, user.username')
            ->select('user.id_user')
            ->where('pelanggan.id_user', session()->get('id_user'))->first();

        if (!$pelanggan) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu.');
        }

        $data = [
            'title' => 'Profil',
            'pageTitle' => 'Profil Pelanggan',
            'p' => $pelanggan,
            'jenis_kelamin' => $pelanggan['jenis_kelamin'],
        ];
        return view('pelanggan/profil', $data);
    }
    public function editProfil($id_pelanggan)
    {
        $userModel = new UserModel();
        $pelangganModel = new PelangganModel();
        $pelanggan = $pelangganModel->join('user', 'pelanggan.id_user = user.id_user')
            ->select('pelanggan.*, user.username')
            ->select('user.id_user')
            ->where('pelanggan.id_user', session()->get('id_user'))->first();

        if (!$pelanggan) {
            return redirect()->to(base_url('profil'))->with('error', 'Pelanggan tidak ditemukan.');
        }

        $dataPelanggan = [
            'nama' => $this->request->getPost('nama'),
            'alamat' => $this->request->getPost('alamat'),
            'no_hp' => $this->request->getPost('no_hp'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
        ];

        $password = $this->request->getPost('password');

        $dataUser = [
            'username' => $this->request->getPost('username'),
        ];

        if ($password) {
            $dataUser['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $up = $pelangganModel->update($id_pelanggan, $dataPelanggan);
        $uu = $userModel->update($pelanggan['id_user'], $dataUser);

        if ($up && $uu) {
            return redirect()->to(base_url('profil'))->with('success', 'Profil berhasil diperbarui.');
        } else {
            return redirect()->back()->with('error', 'Gagal memperbarui profil.');
        }
    }
}
