<?php
namespace App\Controllers;

use App\Models\ProdukModel;

class Produk extends BaseController
{
    protected $produkModel;

    public function __construct() { $this->produkModel = new ProdukModel(); }

    public function index()
    {
        return view('produk/index', [
            'judul'  => 'Data Produk',
            'produk' => $this->produkModel->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('form_produk', ['judul' => 'Tambah Produk', 'produk' => null, 'aksi' => site_url('produk/simpan')]);
    }

    public function store()
    {
        if (! $this->validate($this->aturanValidasi())) return $this->balikError();
        $data = $this->dataForm();
        if (! $this->uploadGambar($data)) return $this->balikError();

        $this->produkModel->insert($data);
        return $this->ke('Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (! $produk = $this->produkModel->find($id)) return $this->ke('Data produk tidak ditemukan.');
        return view('form_produk', ['judul' => 'Edit Produk', 'produk' => $produk, 'aksi' => site_url('produk/update/' . $id)]);
    }

    public function update($id)
    {
        if (! $this->produkModel->find($id)) return $this->ke('Data produk tidak ditemukan.');
        if (! $this->validate($this->aturanValidasi())) return $this->balikError();
        $data = $this->dataForm();
        if (! $this->uploadGambar($data)) return $this->balikError();

        $this->produkModel->update($id, $data); // tanpa gambar baru, gambar lama tetap
        return $this->ke('Produk berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (! $this->produkModel->find($id)) return $this->ke('Data produk tidak ditemukan.');
        $this->produkModel->delete($id);
        return $this->ke('Produk berhasil dihapus.');
    }

    public function detail($id)
    {
        if (! $produk = $this->produkModel->find($id)) return $this->ke('Data produk tidak ditemukan.');
        return view('produk/detail', ['judul' => 'Detail Produk', 'produk' => $produk]);
    }

    private function ke(string $pesan)
    {
        return redirect()->to(site_url('produk'))->with('pesan', $pesan);
    }

    private function balikError()
    {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    // false = gambar tidak valid. Tanpa file diunggah = lolos.
    private function uploadGambar(array &$data): bool
    {
        $file = $this->request->getFile('gambar_produk');
        if (! $file || ! $file->isValid() || $file->hasMoved()) return true;

        if (! $this->validate(['gambar_produk' => 'is_image[gambar_produk]|mime_in[gambar_produk,image/jpg,image/jpeg,image/png,image/webp]|max_size[gambar_produk,2048]'])) {
            return false;
        }
        $folder = FCPATH . 'uploads/produk';
        if (! is_dir($folder)) mkdir($folder, 0755, true);

        $data['gambar_produk'] = $file->getRandomName();
        $file->move($folder, $data['gambar_produk']);
        return true;
    }

    private function aturanValidasi()
    {
        return [
            'kode_produk' => 'required|max_length[30]',
            'nama_produk' => 'required|max_length[150]',
            'kategori'    => 'permit_empty|max_length[100]',
            'harga'       => 'required|decimal|greater_than_equal_to[0]',
            'stok'        => 'required|integer|greater_than_equal_to[0]',
        ];
    }

    private function dataForm()
    {
        return [
            'kode_produk' => trim((string) $this->request->getPost('kode_produk')),
            'nama_produk' => trim((string) $this->request->getPost('nama_produk')),
            'kategori'    => trim((string) $this->request->getPost('kategori')) ?: null,
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
        ];
    }
}