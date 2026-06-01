<nav class="navbar">
    <div class="brand">Smart<span>Parking</span> Report</div>
    <nav>
        <a href="dashboard.php" <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'class="aktif"' : '' ?>>Dashboard</a>
        <a href="laporan.php" <?= basename($_SERVER['PHP_SELF']) == 'laporan.php' ? 'class="aktif"' : '' ?>>Laporan</a>
        <a href="tambah_laporan.php" <?= basename($_SERVER['PHP_SELF']) == 'tambah_laporan.php' ? 'class="aktif"' : '' ?>>+ Tambah</a>
    </nav>

    <div class="profile-dropdown">
        <div class="profile-trigger" onclick="toggleDropdown()">
            <div class="avatar-circle"><?= strtoupper(substr($_SESSION['nama'] ?? 'O', 0, 1)) ?></div>
            <span class="profile-name"><?= htmlspecialchars($_SESSION['nama'] ?? 'Operator') ?></span>
            <span class="arrow">▾</span>
        </div>
        <div class="dropdown-menu" id="dropdownMenu">
            <div class="dropdown-header">
                <div class="dh-nama"><?= htmlspecialchars($_SESSION['nama'] ?? 'Operator') ?></div>
                <div class="dh-role">Operator</div>
            </div>
            <div class="dropdown-divider"></div>
            <a href="logout.php" class="dropdown-item logout-item">⬡ Keluar</a>
        </div>
    </div>
</nav>

<style>
.profile-dropdown { position: relative; }

.profile-trigger {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    padding: 5px 8px;
    border-radius: 5px;
    transition: background 0.15s;
}
.profile-trigger:hover { background: rgba(255,255,255,0.1); }

.avatar-circle {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #7ecbff;
    color: #1a3c5e;
    font-size: 13px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.profile-name { font-size: 13px; color: #cce5ff; }
.arrow { font-size: 11px; color: #cce5ff; }

.dropdown-menu {
    display: none;
    position: absolute;
    right: 0;
    top: calc(100% + 10px);
    background: #fff;
    border: 1px solid #dde3ea;
    border-radius: 6px;
    min-width: 180px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.12);
    z-index: 999;
}
.dropdown-menu.show { display: block; }

.dropdown-header { padding: 12px 14px 10px; }
.dh-nama { font-size: 13px; font-weight: 600; color: #1a3c5e; }
.dh-role { font-size: 11px; color: #999; margin-top: 1px; }
.dropdown-divider { border-top: 1px solid #eee; }

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 14px;
    font-size: 13px;
    color: #444;
    text-decoration: none;
    transition: background 0.15s;
}
.dropdown-item:hover { background: #f5f7fa; }
.logout-item { color: #c0392b; }
.logout-item:hover { background: #fdf1f0; }
</style>

<script>
function toggleDropdown() {
    document.getElementById('dropdownMenu').classList.toggle('show');
}
document.addEventListener('click', function(e) {
    var d = document.querySelector('.profile-dropdown');
    if (d && !d.contains(e.target)) {
        document.getElementById('dropdownMenu').classList.remove('show');
    }
});
</script>
