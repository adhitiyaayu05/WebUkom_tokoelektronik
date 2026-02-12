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
            <h1 style="color: var(--text-dark); margin: 0; font-weight: 600;">Tambah Produk Baru</h1>
            <a href="<?= base_url('produk') ?>" class="btn btn-secondary" style="white-space: nowrap;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <!-- FORM CONTAINER -->
        <div class="row">
            <div class="col-lg-6" style="padding: 10px;">
                <div class="card-stat">
                    <!-- VALIDATION ERRORS -->
                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger" role="alert">
                            <h5 style="margin-bottom: 10px;">
                                <i class="fas fa-exclamation-triangle"></i> Validasi Gagal
                            </h5>
                            <?php foreach (session()->getFlashdata('errors') as $field => $message): ?>
                                <p style="margin: 5px 0;">• <?= $message ?></p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- FORM START -->
                    <form action="<?= base_url('produk/store') ?>" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <!-- THUMBNAIL INPUT -->
                        <div class="mb-3">
                            <label class="form-label" style="color: var(--text-dark); font-weight: 600;">
                                <i class="fas fa-image"></i> Thumbnail Produk
                                <span style="color: var(--danger-color);">*</span>
                            </label>
                            <input type="file" 
                                   class="form-control" 
                                   id="thumbnail" 
                                   name="thumbnail" 
                                   accept="image/*" 
                                   required
                                   onchange="previewImage(event)">
                            <small style="color: var(--text-light); display: block; margin-top: 8px;">
                                <i class="fas fa-info-circle"></i>
                                Format: JPG, JPEG, GIF, PNG | Maksimal: 2MB
                            </small>

                            <!-- PREVIEW AREA -->
                            <div id="previewArea" style="display: none; margin-top: 15px;">
                                <label style="color: var(--text-dark); font-weight: 600;">Preview:</label>
                                <img id="previewImage" 
                                     src="" 
                                     alt="Preview" 
                                     style="max-width: 100%; max-height: 200px; border-radius: 8px; border: 1px solid #DFE6E9; margin-top: 10px;">
                            </div>
                        </div>

                        <!-- KATEGORI INPUT -->
                        <div class="mb-3">
                            <label class="form-label" style="color: var(--text-dark); font-weight: 600;">
                                <i class="fas fa-tag"></i> Kategori
                                <span style="color: var(--danger-color);">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   name="kategori" 
                                   placeholder="Contoh: Iphone, Samsung, Xiaomi" 
                                   maxlength="100"
                                   value="<?= old('kategori') ?>"
                                   required>
                            <small style="color: var(--text-light); display: block; margin-top: 5px;">
                                Maksimal 100 karakter
                            </small>
                        </div>

                        <!-- NAMA PRODUK INPUT -->
                        <div class="mb-3">
                            <label class="form-label" style="color: var(--text-dark); font-weight: 600;">
                                <i class="fas fa-box"></i> Nama Produk
                                <span style="color: var(--danger-color);">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   name="produk" 
                                   placeholder="Contoh: Iphone 13 Pro" 
                                   maxlength="100"
                                   value="<?= old('produk') ?>"
                                   required>
                            <small style="color: var(--text-light); display: block; margin-top: 5px;">
                                Maksimal 100 karakter
                            </small>
                        </div>

                        <!-- HARGA INPUT -->
                        <div class="mb-3">
                            <label class="form-label" style="color: var(--text-dark); font-weight: 600;">
                                <i class="fas fa-money-bill"></i> Harga (Rp)
                                <span style="color: var(--danger-color);">*</span>
                            </label>
                            <input type="number" 
                                   class="form-control" 
                                   name="harga" 
                                   placeholder="Contoh: 12000000" 
                                   min="1"
                                   value="<?= old('harga') ?>"
                                   required>
                            <small style="color: var(--text-light); display: block; margin-top: 5px;">
                                Masukkan angka tanpa simbol atau titik
                            </small>
                        </div>

                        <!-- BUTTONS -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 30px;">
                            <button type="reset" class="btn btn-secondary" style="width: 100%; padding: 12px;">
                                <i class="fas fa-redo"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-weight: 600;">
                                <i class="fas fa-save"></i> Simpan Produk
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JAVASCRIPT UNTUK IMAGE PREVIEW -->
<script>
function previewImage(event) {
    const file = event.target.files[0];
    const previewArea = document.getElementById('previewArea');
    const previewImage = document.getElementById('previewImage');

    if (file) {
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!validTypes.includes(file.type)) {
            alert('Format file harus JPG, JPEG, GIF, atau PNG');
            event.target.value = '';
            previewArea.style.display = 'none';
            return;
        }

        if (file.size > 2097152) {  // 2MB
            alert('Ukuran file maksimal 2MB');
            event.target.value = '';
            previewArea.style.display = 'none';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            previewImage.src = e.target.result;
            previewArea.style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        previewArea.style.display = 'none';
    }
}
</script>

<?= view('layouts/footer') ?>