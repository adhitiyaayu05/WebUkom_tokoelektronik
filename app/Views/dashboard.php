<?= view('layouts/header') ?>
<?= view('layouts/sidebar') ?>

<div class="main-content">
    <!-- TOPBAR -->
    <div class="topbar">
        <!-- <div class="search-box">
        <input type="text" placeholder="Cari..." id="searchInput">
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
        <h1 style="color: var(--text-dark); margin-bottom: 30px; font-weight: 600;">Dashboard</h1>

        <!-- STATISTIK CARDS (4 Kartu) -->
        <div class="row" style="margin-bottom: 30px; gap: 0;">
            <!-- EARNINGS MONTHLY -->
            <div class="col-lg-3 col-md-6 col-sm-12" style="padding: 10px;">
                <div class="card-stat">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div>
                            <p style="color: var(--text-light); font-size: 12px; margin-bottom: 5px; text-transform: uppercase; font-weight: 600;">
                                Earnings (Monthly)
                            </p>
                            <h3 style="color: var(--text-dark); margin: 0; font-size: 28px;">$40,000</h3>
                        </div>
                        <i class="fas fa-calendar" style="font-size: 30px; color: var(--text-light); opacity: 0.3;"></i>
                    </div>
                    <hr style="margin: 15px 0; border: none; border-top: 1px solid #E0E0E0;">
                    <p style="color: var(--text-light); font-size: 12px; margin: 0;">
                        <i class="fas fa-arrow-up" style="color: var(--success-color);"></i>
                        <span style="color: var(--success-color); font-weight: 600;">20.1%</span> from last month
                    </p>
                </div>
            </div>

            <!-- EARNINGS ANNUAL -->
            <div class="col-lg-3 col-md-6 col-sm-12" style="padding: 10px;">
                <div class="card-stat">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; min-height: 105px;">
                        <div>
                            <p style="color: var(--text-light); font-size: 12px; margin-bottom: 5px; text-transform: uppercase; font-weight: 600;">
                                Earnings (Annual)
                            </p>
                            <h3 style="color: var(--text-dark); margin: 0; font-size: 28px;">$215,000</h3>
                        </div>
                        <i class="fas fa-dollar-sign" style="font-size: 30px; color: var(--text-light); opacity: 0.3;"></i>
                    </div>
                </div>
            </div>

            <!-- TASKS -->
            <div class="col-lg-3 col-md-6 col-sm-12" style="padding: 10px;">
                <div class="card-stat">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; min-height: 105px;">
                        <div style="width: 100%;">
                            <p style="color: var(--text-light); font-size: 12px; margin-bottom: 5px; text-transform: uppercase; font-weight: 600;">
                                Tasks
                            </p>
                            <h3 style="color: var(--text-dark); margin: 0 0 10px 0; font-size: 28px;">50%</h3>
                            <!-- Progress Bar -->
                            <div style="width: 100%; height: 6px; background: #E0E0E0; border-radius: 3px;">
                                <div style="width: 50%; height: 100%; background: linear-gradient(90deg, #00B894, #00E5A0); border-radius: 3px;"></div>
                            </div>
                        </div>
                        <i class="fas fa-clipboard-list" style="font-size: 30px; color: var(--text-light); opacity: 0.3; margin-left: 10px;"></i>
                    </div>
                </div>
            </div>

            <!-- PENDING REQUESTS -->
            <div class="col-lg-3 col-md-6 col-sm-12" style="padding: 10px;">
                <div class="card-stat">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; min-height: 105px;">
                        <div>
                            <p style="color: var(--text-light); font-size: 12px; margin-bottom: 5px; text-transform: uppercase; font-weight: 600;">
                                Pending Requests
                            </p>
                            <h3 style="color: var(--text-dark); margin: 0; font-size: 28px;">18</h3>
                        </div>
                        <i class="fas fa-users" style="font-size: 30px; color: var(--text-light); opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- CHARTS ROW -->
        <div class="row" style="margin-bottom: 30px; gap: 0;">
            <!-- EARNINGS CHART -->
            <div class="col-lg-8" style="padding: 10px;">
                <div class="card-stat">
                    <h5 style="color: var(--text-dark); margin-bottom: 20px; font-weight: 600;">
                        <i class="fas fa-chart-line"></i> Earnings Overview
                    </h5>
                    <canvas id="earningsChart" style="max-height: 300px;"></canvas>
                </div>
            </div>

            <!-- REVENUE CHART -->
            <div class="col-lg-4" style="padding: 10px;">
                <div class="card-stat">
                    <h5 style="color: var(--text-dark); margin-bottom: 20px; font-weight: 600; min-height: 58px;">
                        <i class="fas fa-chart-pie"></i> Revenue Sources
                    </h5>
                    <canvas id="revenueChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function(e) {
        if (e.key === 'Enter') {
            // Hanya untuk reference, search di dashboard adalah dummy
            alert('Search di dashboard hanya untuk tampilan');
        }
    });
</script>
<?= view('layouts/footer') ?>