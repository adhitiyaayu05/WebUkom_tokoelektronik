<?= view('layouts/header') ?>
<?= view('layouts/sidebar') ?>

<div class="main-content">
    <!-- TOPBAR -->
    <div class="topbar">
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
        <!-- FLASH MESSAGES (Success/Error) -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i>
                <strong>Berhasil!</strong> <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i>
                <strong>Error!</strong> <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- HEADER SECTION -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; gap: 15px; flex-wrap: wrap;">
            <h1 style="color: var(--text-dark); margin: 0; font-weight: 600;">Daftar Produk</h1>
            <a href="<?= base_url('produk/create') ?>" class="btn btn-primary" style="white-space: nowrap;">
                <i class="fas fa-plus"></i> Tambah Produk
            </a>
        </div>

        <!-- PRODUCTS TABLE -->
        <div class="card-stat" style="padding: 0; overflow: hidden;">
            <div style="overflow-x: auto;">
                <table class="table table-hover" style="margin-bottom: 0;">
                    <thead style="background: #F0F2F5; border-bottom: 2px solid #E0E0E0;">
                        <tr>
                            <th style="color: var(--text-dark); padding: 15px; text-align: center; width: 50px;">#</th>
                            <th style="color: var(--text-dark); padding: 15px;">Thumbnail</th>
                            <th style="color: var(--text-dark); padding: 15px;">Produk</th>
                            <th style="color: var(--text-dark); padding: 15px;">Kategori</th>
                            <th style="color: var(--text-dark); padding: 15px; text-align: right;">Harga</th>
                            <th style="color: var(--text-dark); padding: 15px; text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($produk)): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($produk as $item): ?>
                                <tr style="border-bottom: 1px solid #E0E0E0;">
                                    <!-- NO -->
                                    <td style="color: var(--text-dark); padding: 15px; text-align: center; font-weight: 500;">
                                        <?= $no++ ?>
                                    </td>

                                    <!-- THUMBNAIL -->
                                    <td style="padding: 15px;">
                                        <?php if ($item['thumbnail'] && file_exists(ROOTPATH . 'public/uploads/' . $item['thumbnail'])): ?>
                                            <img src="<?= base_url('uploads/' . $item['thumbnail']) ?>" 
                                                 alt="<?= htmlspecialchars($item['produk']) ?>" 
                                                 style="width: 80px; height: 80px; object-fit: cover; border-radius: 6px; border: 1px solid #DFE6E9;">
                                        <?php else: ?>
                                            <div style="width: 80px; height: 80px; background: #F0F2F5; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-image" style="color: var(--text-light); font-size: 24px;"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>

                                    <!-- PRODUK NAME -->
                                    <td style="color: var(--text-dark); padding: 15px; font-weight: 500;">
                                        <?= htmlspecialchars($item['produk']) ?>
                                    </td>

                                    <!-- KATEGORI -->
                                    <td style="color: var(--text-dark); padding: 15px;">
                                        <span style="background: #E3E3F3; color: var(--primary-color); padding: 6px 12px; border-radius: 20px; font-size: 12px; display: inline-block;">
                                            <?= htmlspecialchars($item['kategori']) ?>
                                        </span>
                                    </td>

                                    <!-- HARGA -->
                                    <td style="color: var(--text-dark); padding: 15px; text-align: right; font-weight: 600;">
                                        Rp. <?= number_format($item['harga'], 0, ',', '.') ?>
                                    </td>

                                    <!-- ACTION BUTTONS -->
                                    <td style="padding: 15px; text-align: center;">
                                        <div style="display: flex; gap: 8px; justify-content: center; flex-wrap: wrap;">
                                            <a href="<?= base_url('produk/edit/' . $item['id']) ?>" 
                                               class="btn btn-primary" 
                                               style="padding: 6px 12px; font-size: 12px; white-space: nowrap;">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a href="<?= base_url('produk/delete/' . $item['id']) ?>" 
                                               class="btn btn-danger" 
                                               style="padding: 6px 12px; font-size: 12px; white-space: nowrap;"
                                               onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 50px 20px; color: var(--text-light);">
                                    <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 15px; opacity: 0.5;"></i>
                                    <p style="margin: 0; margin-bottom: 15px;">Tidak ada produk saat ini</p>
                                    <a href="<?= base_url('produk/create') ?>" class="btn btn-primary" style="display: inline-block;">
                                        <i class="fas fa-plus"></i> Tambah Produk Pertama
                                    </a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/footer') ?>