<?php

namespace App\Controllers;

use App\Controllers\BaseController;

use App\Models\KeranjangModel;
use App\Models\TransaksiModel;
use App\Models\DetailTransaksiModel;
use App\Models\PelangganModel;

use DateTime;

use Dompdf\Dompdf;
use Dompdf\Options;


use CodeIgniter\HTTP\ResponseInterface;

class Transaksi extends BaseController
{
    public function index()
    {
        $transaksiModel = new TransaksiModel();
        $pelangganModel = new PelangganModel();
        $pelanggan = $pelangganModel->where('id_user', session()->get('id_user'))->first();

        $trx = $transaksiModel->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan')
            ->select('transaksi.*, pelanggan.nama')
            ->where('transaksi.id_pelanggan', $pelanggan['id_pelanggan'])
            ->orderBy('transaksi.waktu', 'DESC')
            ->findAll();
        // dd($pelanggan);
        $data = [
            'user' => $pelanggan,
            'title' => 'Transaksi',
            'pageTitle' => 'Daftar Transaksi',
            'transaksi' => $trx,
            'pelanggan' => $pelangganModel->find(session()->get('id_pelanggan')),
        ];

        return view('pelanggan/transaksi', $data);
    }
    public function detail($id_trx)
    {
        $dTrxM = new DetailTransaksiModel();
        $dtrx = $dTrxM->join('transaksi', 'detail_transaksi.id_trx = transaksi.id_trx')
            ->join('produk', 'detail_transaksi.id_produk = produk.id_produk')
            ->join('kategori', 'produk.id_kategori = kategori.id_kategori')
            ->select('transaksi.*, detail_transaksi.*, produk.nama as namaP, produk.harga, kategori.satuan')
            ->where('detail_transaksi.id_trx', $id_trx);
        $dtrx = $dtrx->findAll();
        $data = [
            'title' => 'Detail Transaksi',
            'pageTitle' => 'Detail Transaksi',
            'id_trx' => $id_trx,
            'transaksi' => $dtrx,
        ];
        return view('pelanggan/detail', $data);
    }
    public function detailAdmin($id_trx)
    {
        $dTrxM = new DetailTransaksiModel();
        $dtrx = $dTrxM->join('transaksi', 'detail_transaksi.id_trx = transaksi.id_trx')
            ->join('produk', 'detail_transaksi.id_produk = produk.id_produk')
            ->join('kategori', 'produk.id_kategori = kategori.id_kategori')
            ->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan')
            ->select('transaksi.*, detail_transaksi.*, produk.nama as namaP, produk.harga, kategori.satuan, pelanggan.nama as namaPel')
            ->where('detail_transaksi.id_trx', $id_trx);
        $dtrx = $dtrx->findAll();
        $pelanggan = $dtrx[0]['namaPel'];
        $data = [
            'title' => 'Detail Transaksi',
            'pageTitle' => 'Detail Transaksi',
            'id_trx' => $id_trx,
            'transaksi' => $dtrx,
            'namaPel' => $pelanggan
        ];
        return view('admin/transaksi/detail', $data);
    }
    public function success()
    {
        $json = $this->request->getBody();
        $data = json_decode($json, true);

        if (!$data) {
            return $this->response->setJSON(['error' => 'Invalid JSON'])->setStatusCode(400);
        }

        $orderId = $data['order_id'];
        $paymentType = $data['payment_type'];
        $status = $data['transaction_status'];
        $total = $data['gross_amount'] ?? 0;

        $keranjangModel = new KeranjangModel();
        $keranjang = $keranjangModel->where('id_pelanggan', $data['id_pelanggan'])->findAll();

        $transaksiModel = new TransaksiModel();
        $saved1 = $transaksiModel->insert([
            'id_trx' => $orderId,
            'id_pelanggan' => $data['id_pelanggan'],
            'total' => $total,
            'metode_byr' => $paymentType,
            'status' => $status,
        ]);

        $detailData = [];

        for ($i = 0; $i < count($data['id_produk']); $i++) {
            $desain = null;
            foreach ($keranjang as $k) {
                if ($k['id_produk'] == $data['id_produk'][$i]) {
                    $desain = $k['desain'];
                    break;
                }
            }

            $detailData[] = [
                'id_trx' => $orderId,
                'id_produk' => $data['id_produk'][$i],
                'qty' => $data['jumlah'][$i],
                'subtotal' => $data['subtotal'][$i],
                'desain' => $desain,
            ];
        }

        $detailTransaksiModel = new DetailTransaksiModel();
        $saved2 = $detailTransaksiModel->insertBatch($detailData);

        if ($saved1 !== false && $saved2 !== false) {
            $keranjangModel->where('id_pelanggan', $data['id_pelanggan'])->delete();

            return $this->response->setJSON(['message' => 'Transaksi berhasil disimpan']);
        } else {
            return $this->response->setJSON(['error' => 'Gagal menyimpan transaksi'])->setStatusCode(500);
        }
    }
    public function selesaiOrder($id)
    {
        $dTrxM = new DetailTransaksiModel();

        $order = $dTrxM->find($id);
        if (!$order) {
            return redirect()->back()->with('error', 'Data order tidak ditemukan.');
        }

        $exe = $dTrxM->update($id, ['status' => 1]);

        if ($exe) {
            return redirect()->back()->with('success', 'Berhasil selesaikan order');
        } else {
            return redirect()->back()->with('error', 'Gagal selesaikan order');
        }
    }

    public function cetakNota($id_trx)
    {
        $dTrxM = new DetailTransaksiModel();
        $transaksiModel = new TransaksiModel();

        $trx = $dTrxM
            ->join('transaksi', 'transaksi.id_trx = detail_transaksi.id_trx')
            ->join('produk', 'detail_transaksi.id_produk = produk.id_produk')
            ->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan')
            ->join('kategori', 'produk.id_kategori = kategori.id_kategori')
            ->select('transaksi.*, transaksi.status as statusT, detail_transaksi.*, detail_transaksi.status as statusD, produk.nama as namaPr, pelanggan.*, kategori.satuan')
            ->where('detail_transaksi.id_trx', $id_trx)
            ->findAll();

        if (!$trx || count($trx) === 0) {
            return 'Transaksi tidak ditemukan.';
        }

        $id_pelanggan = $trx[0]['id_pelanggan'];

        $jumlahOrder = $transaksiModel->where('id_pelanggan', $id_pelanggan)->countAllResults();

        $totalRow = $dTrxM->selectSum('subtotal')->where('id_trx', $id_trx)->first();
        $total = $totalRow['subtotal'] ?? 0;
        $diskon = 0;

        if ($jumlahOrder > 10 || $total > 200000) {
            $diskon = $total * 0.15;
        }

        $totalFix = $total - $diskon;

        // dd($totalFix, $totalPembelian, $diskon);
        $waktu = $trx[0]['waktu'];
        $dt = new DateTime($waktu);

        $dmy = $dt->format('d-m-Y');
        $his = $dt->format('H:i:s');

        $data = [
            'id_trx' => $id_trx,
            'dmy' => $dmy,
            'his' => $his,
            'nama' => $trx[0]['nama'],
            'no_hp' => $trx[0]['no_hp'],
            'alamat' => $trx[0]['alamat'],
            'statusD' => $trx[0]['statusD'],
            'statusT' => $trx[0]['statusT'],
            'subtotal' => $total,
            'total' => $totalFix,
            'diskon' => $diskon,
            'produk' => $trx
        ];

        $html = view('nota', $data);

        // return $html;

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper([0, 0, 227, 500], 'portrait');
        $dompdf->render();

        return $dompdf->stream($id_trx, ['Attachment' => 0]);
    }
}
