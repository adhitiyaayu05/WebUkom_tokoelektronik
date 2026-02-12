<?= view('layouts/header') ?>
<?= view('layouts/sidebar') ?>

<div class="main-content">
    <!-- TOPBAR -->
    <div class="topbar">
        <!-- <div class="search-box">
            <input type="text" placeholder="Cari...">
        </div> -->
         <div class="search-box">
            <form method="GET" style="display: flex; gap: 10px;">
                <input type="text" 
                    name="search" 
                    placeholder="Search for..." 
                    value="<?= $_GET['search'] ?? '' ?>"
                    style="flex: 1;">
                <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">
                    <i class="fas fa-search"></i>
                 </button>
            </form>
        </div>
        <div class="right-section">
            <i class="fas fa-bell" style="font-size: 20px; color: var(--text-light); cursor: pointer;"></i>
            <i class="fas fa-envelope" style="font-size: 20px; color: var(--text-light); cursor: pointer;"></i>
            <div class="profile">
                <img src="<?= base_url('images/logouserlucu.jpg') ?>" alt="User">
                <span>admin</span>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div style="padding: 30px;">
        <!-- HEADER SECTION -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h1 style="color: var(--text-dark); margin: 0; font-weight: 600;">Edit Produk</h1>
            <a href="<?= base_url('produk') ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <!-- FORM -->
        <div class="row">
            <div class="col-lg-6" style="padding: 10px;">
                <div class="card-stat">
                    
                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger">
                            <?php foreach (session()->getFlashdata('errors') as $field => $message): ?>
                                <p><?= $message ?></p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('produk/update/' . $produk['id']) ?>" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <!-- THUMBNAIL SAAT INI -->
                        <?php if ($produk['thumbnail']): ?>
                            <div class="mb-3">
                                <label style="color: var(--text-dark);">Thumbnail Saat Ini</label>
                                <div>
                                    <img src="<?= base_url('uploads/' . $produk['thumbnail']) ?>" 
                                         alt="<?= $produk['produk'] ?>" 
                                         style="width: 150px; height: 150px; object-fit: cover; border-radius: 4px;">
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- THUMBNAIL BARU -->
                        <div class="mb-3">
                            <label class="form-label" style="color: var(--text-dark);">Thumbnail Baru (Opsional)</label>
                            <input type="file" class="form-control" name="thumbnail" accept="image/*">
                            <small style="color: var(--text-light);">Biarkan kosong jika tidak ingin mengubah</small>
                        </div>

                        <!-- KATEGORI -->
                        <div class="mb-3">
                            <label class="form-label" style="color: var(--text-dark);">Kategori</label>
                            <input type="text" class="form-control" name="kategori" value="<?= $produk['kategori'] ?>" required>
                        </div>

                        <!-- NAMA PRODUK -->
                        <div class="mb-3">
                            <label class="form-label" style="color: var(--text-dark);">Nama Produk</label>
                            <input type="text" class="form-control" name="produk" value="<?= $produk['produk'] ?>" required>
                        </div>

                        <!-- HARGA -->
                        <div class="mb-3">
                            <label class="form-label" style="color: var(--text-dark);">Harga (Rp.)</label>
                            <input type="number" class="form-control" name="harga" value="<?= $produk['harga'] ?>" required>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/footer') ?>