<aside class="sidebar">
    <div class="logo">
        <i class="fas fa-shopping-bag"></i>
        <span>SB ADMIN 2</span>
    </div>

    <ul class="nav-menu">
        <li>
            <a href="<?= base_url() ?>" class="<?= (current_url() == base_url()) ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="<?= base_url('produk') ?>" class="<?= (strpos(current_url(), 'produk') !== false) ? 'active' : '' ?>">
                <i class="fas fa-box"></i>
                <span>Produk</span>
            </a>
        </li>
    </ul>
</aside>