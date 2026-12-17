<style>
    .img img {
        margin-right: -10px;
        /* Menambahkan jarak di kanan setiap gambar, kecuali gambar terakhir */
    }

    .img img:last-child {
        margin-right: 0;
        /* Menghapus margin kanan dari gambar terakhir */
    }

    .btn-primary {
        font-size: 12px;
        color: white;
        padding: 8px 12px;
        background-color: #2C65EB;
        border-radius: 8px;
    }

    .btn-secondary {
        font-size: 12px;
        color: #282828;
        padding: 8px 12px;
        background-color: none;
        border-radius: 8px;
        border: 1px solid #DEE6ED;
    }

    /* Update warna active menjadi putih */
    .list_data_active {
        font-size: 16px;
        padding: 14px 16px;
        background-color: #0B0B0D;
        border: 1px solid #FFFFFF1A;
        border-radius: 10px;
        color: #FFFFFF;
        /* Diubah ke putih */
        font-weight: 500;
        display: flex;
        /* Tambah flex agar icon sejajar */
        align-items: center;
    }

    .list_data_active a {
        color: #FFFFFF;
        /* Link jadi putih */
        text-decoration: none;
    }

    /* Update inactive agar flex juga */
    .list_data_inactive {
        font-size: 16px;
        padding: 14px 16px;
        background-color: transparent;
        border-radius: 10px;
        color: #FFFFFF;
        font-weight: 400;
        display: flex;
        /* Tambah flex agar icon sejajar */
        align-items: center;
    }

    .list_data_inactive a {
        color: #FFFFFF;
        text-decoration: none;
    }

    /* Style khusus untuk icon di dalam menu */
    .menu-icon {
        width: 18px;
        height: 18px;
        margin-right: 12px;
        /* Jarak icon ke teks */
        object-fit: contain;
    }

    .sidebar-wrapper {
        border-right: 1px solid rgba(255, 255, 255, 0.1);
        padding-right: 18px;
    }

    .sidebar-inner {
        height: 100%;
        padding-top: 12px;
    }

    .menu-list>div {
        margin-bottom: 10px;
    }
</style>
<div class="sidebar-inner h-100">
    <div class="menu-list">
        <div class="<?= ($type == 'edit_profile') ? 'list_data_active' : 'list_data_inactive'; ?>">
            <img src="<?= base_url('public/icon/profile/solar_user-outline.svg'); ?>" class="menu-icon" alt="icon">
            <a href="<?= base_url('UserProfile/index/edit_profile') ?>">Edit Profile</a>
        </div>

        <div class="<?= ($type == 'change_password') ? 'list_data_active' : 'list_data_inactive'; ?>">
            <img src="<?= base_url('public/icon/profile/mdi_password-outline.svg'); ?>" class="menu-icon" alt="icon">
            <a href="<?= base_url('UserProfile/index/change_password') ?>">Change Password</a>
        </div>

        <div class="<?= ($type == 'settings') ? 'list_data_active' : 'list_data_inactive'; ?>">
            <img src="<?= base_url('public/icon/profile/solar_settings-linear.svg'); ?>" class="menu-icon" alt="icon">
            <a href="<?= base_url('UserProfile/index/settings') ?>">Settings</a>
        </div>

        <!-- <div class=" ($type == 'access') ? 'list_data_active' : 'list_data_inactive'; ?>">
            <img src=" base_url('public/icon/profile/ic-Access.svg'); ?>" class="menu-icon" alt="icon">
            <a href=" base_url('UserProfile/index/access') ?>">Access</a>
        </div> -->

        <div class="<?= ($type == 'Logout') ? 'list_data_active' : 'list_data_inactive'; ?>">
            <img src="<?= base_url('public/icon/profile/material-symbols_logout-rounded.svg'); ?>" class="menu-icon" alt="icon">
            <a href="<?= base_url('Backoffice/logout') ?>">Logout</a>
        </div>
    </div>
</div>
