<?php

namespace App\Controllers;

use App\Models\ProdukModel;

class Produk extends BaseController
{
    protected $produkModel;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
    }

    // ===== READ: Tampilkan daftar semua produk =====
public function index()
{
    // Ambil search parameter
    $search = $this->request->getGet('search');
    
    if ($search) {
        // Filter produk berdasarkan search
        $produk = $this->produkModel
            ->like('produk', $search)
            ->orLike('kategori', $search)
            ->findAll();
    } else {
        // Tampilkan semua produk jika tidak ada search
        $produk = $this->produkModel->findAll();
    }

    $data = [
        'title' => 'Daftar Produk',
        'produk' => $produk,
        'search' => $search ?? ''
    ];

    return view('produk/index', $data);
}

    // ===== CREATE: Tampilkan form tambah produk =====
    public function create()
    {
        return view('produk/create', ['title' => 'Tambah Produk']);
    }

// ===== CREATE: Proses simpan produk baru =====
public function store()
{
    // Ambil file yang di-upload
    $file = $this->request->getFile('thumbnail');
    
    // Validasi file wajib ada
    if (!$file || $file->getSize() == 0) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Pilih file gambar terlebih dahulu');
    }
    
    // Validasi tipe file
    $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    if (!in_array($file->getMimeType(), $allowedMimes)) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Format harus JPG, PNG, atau GIF');
    }
    
    // Validasi ukuran (max 2MB)
    if ($file->getSize() > 2097152) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Ukuran max 2MB');
    }
    
    // Buat folder uploads jika belum ada
    $uploadPath = ROOTPATH . 'public/uploads/';
    if (!is_dir($uploadPath)) {
        @mkdir($uploadPath, 0777, true);
    }
    
    // Upload file
    $filename = $file->getRandomName();
    $file->move($uploadPath, $filename);
    
    // Ambil form data
    $kategori = $this->request->getPost('kategori');
    $produk = $this->request->getPost('produk');
    $harga = $this->request->getPost('harga');
    
    // Simpan ke database
    $this->produkModel->insert([
        'thumbnail' => $filename,
        'kategori' => $kategori,
        'produk' => $produk,
        'harga' => $harga
    ]);
    
    // Redirect ke halaman list
    return redirect()->to('/produk')
        ->with('success', 'Produk berhasil ditambahkan');
}
    // ===== UPDATE: Tampilkan form edit produk =====
    public function edit($id)
    {
        // Cari produk berdasarkan ID
        $produk = $this->produkModel->find($id);
        
        // Jika tidak ditemukan
        if (!$produk) {
            return redirect()->to('/produk')
                ->with('error', 'Produk tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Produk',
            'produk' => $produk
        ];

        return view('produk/edit', $data);
    }

// ===== UPDATE: Proses update produk =====
public function update($id)
{
    // Cari produk
    $produk = $this->produkModel->find($id);
    
    if (!$produk) {
        return redirect()->to('/produk')
            ->with('error', 'Produk tidak ditemukan');
    }
    
    // Ambil form data
    $kategori = $this->request->getPost('kategori');
    $produkName = $this->request->getPost('produk');
    $harga = $this->request->getPost('harga');
    
    // Siapkan data update
    $updateData = [
        'kategori' => $kategori,
        'produk' => $produkName,
        'harga' => $harga
    ];
    
    // Handle file upload (opsional)
    $file = $this->request->getFile('thumbnail');
    
    if ($file && $file->getSize() > 0 && $file->isValid() && !$file->hasMoved()) {
        
        // Validasi tipe file
        $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!in_array($file->getMimeType(), $allowedMimes)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Format harus JPG, PNG, atau GIF');
        }
        
        // Validasi ukuran
        if ($file->getSize() > 2097152) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ukuran max 2MB');
        }
        
        // Hapus file lama jika ada
        if ($produk['thumbnail'] && file_exists(ROOTPATH . 'public/uploads/' . $produk['thumbnail'])) {
            @unlink(ROOTPATH . 'public/uploads/' . $produk['thumbnail']);
        }
        
        // Upload file baru
        $uploadPath = ROOTPATH . 'public/uploads/';
        if (!is_dir($uploadPath)) {
            @mkdir($uploadPath, 0777, true);
        }
        
        $newFilename = $file->getRandomName();
        $file->move($uploadPath, $newFilename);
        $updateData['thumbnail'] = $newFilename;
    }
    
    // Update database
    $this->produkModel->update($id, $updateData);
    
    return redirect()->to('/produk')
        ->with('success', 'Produk berhasil diubah');
} 

    // ===== DELETE: Hapus produk =====
    public function delete($id)
    {
        $produk = $this->produkModel->find($id);
        
        if (!$produk) {
            return redirect()->to('/produk')
                ->with('error', 'Produk tidak ditemukan');
        }

        // Hapus file thumbnail
        if ($produk['thumbnail'] && file_exists(ROOTPATH . 'public/uploads/' . $produk['thumbnail'])) {
            unlink(ROOTPATH . 'public/uploads/' . $produk['thumbnail']);
        }

        // Hapus dari database
        $this->produkModel->delete($id);

        return redirect()->to('/produk')
            ->with('success', 'Produk berhasil dihapus');
    }

    // ===== READ: Tampilkan detail satu produk (Optional) =====
    public function show($id)
    {
        $produk = $this->produkModel->find($id);
        
        if (!$produk) {
            return redirect()->to('/produk')
                ->with('error', 'Produk tidak ditemukan');
        }

        $data = [
            'title' => 'Detail Produk',
            'produk' => $produk
        ];

        return view('produk/show', $data);
    }
}