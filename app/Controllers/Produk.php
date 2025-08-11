<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

use App\Models\ProdukModel;
use App\Models\KategoriModel;

class Produk extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        if (!in_array(session()->get('role'), ['admin', 'superuser'])) {
            return redirect()->to('/')->with('error', 'Access denied');
        }
        $produkModel = new ProdukModel();
        $produkData = $produkModel
            ->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left')
            ->select('produk.*, kategori.nama as namaK')
            ->findAll();

        $data = [
            'title' => 'Data Produk',
            'pageTitle' => 'Kelola Data Produk',
            'produk' => $produkData,
        ];

        return view('admin/produk/index', $data);
    }
    public function tambah()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        if (!in_array(session()->get('role'), ['admin', 'superuser'])) {
            return redirect()->to('/')->with('error', 'Access denied');
        }
        $kategoriModel = new KategoriModel();
        $kategoriData = $kategoriModel->findAll();

        $data = [
            'title' => 'Tambah Produk',
            'pageTitle' => 'Tambah Data Produk',
            'kategori' => $kategoriData,
        ];
        return view('admin/produk/tambah', $data);
    }
    public function create()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        if (!in_array(session()->get('role'), ['admin', 'superuser'])) {
            return redirect()->to('/')->with('error', 'Access denied');
        }

        $produkModel = new ProdukModel();

        $rules = [
            'kode' => [
                'rules' => 'required|is_unique[produk.kode]',
                'errors' => [
                    'required' => 'Kode produk harus diisi',
                    'is_unique' => 'Kode produk tidak boleh sama'
                ]
            ],
            'nama' => [
                'rules' => 'required',
                'errors' => ['required' => 'Nama produk harus diisi']
            ],
            'harga' => [
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Harga harus diisi',
                    'numeric' => 'Harga harus berupa angka'
                ]
            ],
            'deskripsi' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Deskripsi harus diisi',
                ]
            ],

        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = [
            'kode' => $this->request->getPost('kode'),
            'nama' => $this->request->getPost('nama'),
            'harga' => $this->request->getPost('harga'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'id_kategori' => $this->request->getPost('kategori'),
            'status' => 1,
        ];

        $file = $this->request->getFile('foto');
        if ($file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('dist/img/produk', $newName);
            $data['foto'] = $newName;
        }

        // dd($data);
        if ($produkModel->insert($data)) {
            return redirect()->to('admin/produk')->with('success', 'Produk berhasil ditambahkan');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan produk');
        }
    }
    public function edit($id_produk)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        if (!in_array(session()->get('role'), ['admin', 'superuser'])) {
            return redirect()->to('/')->with('error', 'Access denied');
        }
        $produkModel = new ProdukModel();
        $kategoriModel = new KategoriModel();
        $kategoriData = $kategoriModel->findAll();
        $produkData = $produkModel->find($id_produk);

        if (!$produkData) {
            return redirect()->to('admin/produk')->with('error', 'Produk tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Produk',
            'pageTitle' => 'Edit Data Produk',
            'p' => $produkData,
            'kategori' => $kategoriData,
        ];

        return view('admin/produk/edit', $data);
    }
    public function update($id_produk)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        if (!in_array(session()->get('role'), ['admin', 'superuser'])) {
            return redirect()->to('/')->with('error', 'Access denied');
        }

        $produkModel = new ProdukModel();
        $produkData = $produkModel->find($id_produk);

        if (!$produkData) {
            return redirect()->to('admin/produk')->with('error', 'Produk tidak ditemukan');
        }

        $rules = [
            'nama' => [
                'rules' => 'required',
                'errors' => ['required' => 'Nama produk harus diisi']
            ],
            'harga' => [
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Harga harus diisi',
                    'numeric' => 'Harga harus berupa angka'
                ]
            ],
            'deskripsi' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Deskripsi harus diisi',
                ]
            ],
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama' => $this->request->getPost('nama'),
            'harga' => $this->request->getPost('harga'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'id_kategori' => $this->request->getPost('kategori'),
        ];

        if ($this->request->getPost('kode')) {
            $rules['kode'] = [
                'rules' => 'required|is_unique[produk.kode]',
                'errors' => [
                    'required' => 'Kode produk harus diisi',
                    'is_unique' => 'Kode produk tidak boleh sama'
                ]
            ];
            $data['kode'] = $this->request->getPost('kode');
        }

        $file = $this->request->getFile('foto');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            if (!empty($produkData['foto']) && file_exists('dist/img/produk/' . $produkData['foto'])) {
                unlink('dist/img/produk/' . $produkData['foto']);
            }
            $fileName = $file->getRandomName();
            $file->move('dist/img/produk/', $fileName);
            $data['foto'] = $fileName;
        }

        if ($produkModel->update($id_produk, $data)) {
            return redirect()->to('admin/produk')->with('success', 'Produk berhasil diperbarui');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui produk');
        }
    }
    public function nonaktif($id_produk)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        if (!in_array(session()->get('role'), ['admin', 'superuser'])) {
            return redirect()->to('/')->with('error', 'Access denied');
        }

        $produkModel = new ProdukModel();
        $produkData = $produkModel->find($id_produk);

        if (!$produkData) {
            return redirect()->to('admin/produk')->with('error', 'Produk tidak ditemukan');
        }

        if ($produkModel->update($id_produk, ['status' => 0])) {
            return redirect()->to('admin/produk')->with('success', 'Produk berhasil dinonaktifkan');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menonaktifkan produk');
        }
    }
    public function aktif($id_produk)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        if (!in_array(session()->get('role'), ['admin', 'superuser'])) {
            return redirect()->to('/')->with('error', 'Access denied');
        }

        $produkModel = new ProdukModel();
        $produkData = $produkModel->find($id_produk);

        if (!$produkData) {
            return redirect()->to('admin/produk')->with('error', 'Produk tidak ditemukan');
        }

        if ($produkModel->update($id_produk, ['status' => 1])) {
            return redirect()->to('admin/produk')->with('success', 'Produk berhasil diaktifkan');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengaktifkan produk');
        }
    }
    public function kategori()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        if (!in_array(session()->get('role'), ['admin', 'superuser'])) {
            return redirect()->to('/')->with('error', 'Access denied');
        }
        $kategoriModel = new KategoriModel();
        $kategoriData = $kategoriModel->findAll();

        $data = [
            'title' => 'Data Kategori',
            'pageTitle' => 'Data Kategori',
            'kategori' => $kategoriData,
        ];

        return view('admin/kategori/index', $data);
    }
    public function tambahKategori()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        if (!in_array(session()->get('role'), ['admin', 'superuser'])) {
            return redirect()->to('/')->with('error', 'Access denied');
        }

        $data = [
            'title' => 'Tambah Kategori',
            'pageTitle' => 'Tambah Data Kategori',
        ];
        return view('admin/kategori/tambah', $data);
    }
    public function createKategori()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        if (!in_array(session()->get('role'), ['admin', 'superuser'])) {
            return redirect()->to('/')->with('error', 'Access denied');
        }

        $kategoriModel = new KategoriModel();

        $rules = [
            'nama' => [
                'rules' => 'required',
                'errors' => ['required' => 'Nama kategori harus diisi']
            ],
            'deskripsi' => [
                'rules' => 'required',
                'errors' => ['required' => 'Deskripsi harus diisi']
            ],
            'satuan' => [
                'rules' => 'required',
                'errors' => ['required' => 'Satuan harus diisi']
            ],
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama' => $this->request->getPost('nama'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'satuan' => $this->request->getPost('satuan'),
        ];

        if ($kategoriModel->insert($data)) {
            return redirect()->to('admin/kategori')->with('success', 'Kategori berhasil ditambahkan');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan kategori');
        }
    }
    public function editKategori($id_kategori)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        if (!in_array(session()->get('role'), ['admin', 'superuser'])) {
            return redirect()->to('/')->with('error', 'Access denied');
        }
        $kategoriModel = new KategoriModel();
        $kategoriData = $kategoriModel->find($id_kategori);

        if (!$kategoriData) {
            return redirect()->to('admin/kategori')->with('error', 'Kategori tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Kategori',
            'pageTitle' => 'Edit Data Kategori',
            'kategori' => $kategoriData,
        ];

        return view('admin/kategori/edit', $data);
    }
    public function updateKategori($id_kategori)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        if (!in_array(session()->get('role'), ['admin', 'superuser'])) {
            return redirect()->to('/')->with('error', 'Access denied');
        }

        $kategoriModel = new KategoriModel();
        $kategoriData = $kategoriModel->find($id_kategori);

        if (!$kategoriData) {
            return redirect()->to('admin/kategori')->with('error', 'Kategori tidak ditemukan');
        }

        $rules = [
            'nama' => [
                'rules' => 'required',
                'errors' => ['required' => 'Nama kategori harus diisi']
            ],
            'deskripsi' => [
                'rules' => 'required',
                'errors' => ['required' => 'Deskripsi harus diisi']
            ],
            'satuan' => [
                'rules' => 'required',
                'errors' => ['required' => 'Satuan harus diisi']
            ],
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama' => $this->request->getPost('nama'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'satuan' => $this->request->getPost('satuan'),
        ];

        if ($kategoriModel->update($id_kategori, $data)) {
            return redirect()->to('admin/kategori')->with('success', 'Kategori berhasil diperbarui');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui kategori');
        }
    }
    public function hapusKategori($id_kategori)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        if (!in_array(session()->get('role'), ['admin', 'superuser'])) {
            return redirect()->to('/')->with('error', 'Access denied');
        }

        $kategoriModel = new KategoriModel();
        $kategoriData = $kategoriModel->find($id_kategori);

        if (!$kategoriData) {
            return redirect()->to('admin/kategori')->with('error', 'Kategori tidak ditemukan');
        }

        if ($kategoriModel->delete($id_kategori)) {
            return redirect()->to('admin/kategori')->with('success', 'Kategori berhasil dihapus');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menghapus kategori');
        }
    }
}
