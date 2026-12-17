<?php
$idUser = session()->get('id_user');

$userModel = new \App\Models\UserModel();
$user = $userModel->getUserById($idUser) ?: [];

$namaUser = trim($user['nama_user'] ?? 'User');
$namaUnit = $user['nama_unit'] ?? '';
$initialName = strtoupper(substr($namaUser, 0, 2));
$sideTitle = $side_title ?? '';

$menus = [
    [
        'title' => 'Dashboard',
        'url'   => 'Home',
        'icon'  => 'icon-dashboard.svg',
    ],
    [
        'title' => 'Manpower Request',
        'url'   => 'ManpowerRequest',
        'icon'  => 'icon-manpower-request.svg',
    ],
    [
        'title' => 'Assignment Letter',
        'url'   => 'AssignmentLetter',
        'icon'  => 'icon-assignment-letter.svg',
    ],
    [
        'title' => 'Calendar',
        'url'   => 'Calendar',
        'icon'  => 'icon-calendar.svg',
    ],
    [
        'title' => 'Sesna Team',
        'url'   => 'SesnaTeam',
        'icon'  => 'icon-sesna-team.svg',
    ],
];
?>

<style>
    #sidebar {
        width: 198px;
        min-width: 198px;
        height: 100vh;
        height: 100dvh;
        display: flex;
        flex-direction: column;
        background: #161717;
        border-right: 1px solid var(--Border, #292B30);
        color: #fff;
        overflow: hidden;
        font-family: inherit;
    }

    #sidebar,
    #sidebar * {
        box-sizing: border-box;
    }

    #sidebar .sidebar-profile {
        display: flex;
        align-items: center;
        gap: 8px;
        height: var(--hris-header-height, 67px);
        padding: 0 20px;
        border-bottom: 1px solid var(--Border, #292B30);
        color: #fff;
        text-decoration: none;
        flex-shrink: 0;
    }

    #sidebar .avatar {
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #7C35FA;
        color: #fff;
        font-size: 13px;
        font-weight: 500;
        overflow: hidden;
    }

    #sidebar .avatar img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    #sidebar .sidebar-profile-info {
        min-width: 0;
    }

    #sidebar .sidebar-unit {
        margin: 0 0 3px;
        color: #737373;
        font-size: 10px;
        font-weight: 400;
        line-height: 1.4;
        text-transform: uppercase;
    }

    #sidebar .sidebar-name {
        margin: 0;
        color: #fff;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.5;
    }

    #sidebar .sidebar-unit,
    #sidebar .sidebar-name {
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    #sidebar .sidebar-nav {
        flex: 1;
        min-height: 0;
        width: 100%;
        margin: 0;
        padding: 17px 14px;
        list-style: none;
        overflow-y: auto;
    }

    #sidebar .sidebar-item {
        margin: 0 0 4px;
        padding: 0;
        list-style: none;
    }

    #sidebar .sidebar-link {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 10px;
        width: 100%;
        min-height: 34px;
        padding: 8px 10px;
        border-radius: 5px;
        background: transparent;
        color: #A9ADB7;
        font-size: 13px;
        font-weight: 400;
        line-height: 18px;
        text-decoration: none;
        transition: background-color 0.2s ease;
    }

    #sidebar a.sidebar-link:hover {
        background: #FFFFFF0D;
        color: #fff;
    }

    #sidebar .sidebar-link.active {
        background: #2C65EB1A;
        color: #2C65EB;
    }

    #sidebar:not(.expand) a.sidebar-link span {
        display: inline;
    }

    #sidebar .sidebar-link:focus-visible,
    #sidebar .sidebar-profile:focus-visible {
        outline: 2px solid #7C35FA;
        outline-offset: -2px;
    }

    #sidebar .sidebar-link img {
        display: block;
        width: 16px;
        height: 16px;
        flex: 0 0 16px;
        object-fit: contain;
        filter: brightness(0) saturate(100%) invert(73%) sepia(8%) saturate(270%) hue-rotate(183deg);
    }

    #sidebar .sidebar-link.active img {
        filter: brightness(0) saturate(100%) invert(34%) sepia(82%) saturate(3178%) hue-rotate(213deg);
    }

    #sidebar .sidebar-section {
        margin: 14px 0 4px;
        padding: 0 11px;
        color: #A9ADB7;
        font-size: 11px;
        font-weight: 400;
        line-height: 20px;
    }

    #sidebar .sidebar-footer {
        flex-shrink: 0;
        margin-top: auto;
        padding: 10px 14px 16px;
    }
</style>

<aside id="sidebar">
    <a
        href="<?= base_url('UserProfile/index/edit_profile') ?>"
        class="sidebar-profile"
        title="<?= esc($namaUser, 'attr') ?>">
        <div class="avatar">
            <?php if (!empty($user['profile_image'])): ?>
                <img
                    src="<?= base_url('UserProfile/image/' . $user['id_user']) ?>"
                    alt="Profile Image">
            <?php else: ?>
                <?= esc($initialName) ?>
            <?php endif; ?>
        </div>

        <div class="sidebar-profile-info">
            <p class="sidebar-unit"><?= esc($namaUnit) ?></p>
            <p class="sidebar-name"><?= esc($namaUser) ?></p>
        </div>
    </a>

    <ul class="sidebar-nav">
        <?php foreach ($menus as $menu): ?>
            <?php $isActive = $sideTitle === $menu['title']; ?>

            <?php if ($menu['title'] === 'Manpower Request'): ?>
                <li class="sidebar-section">HR Operation</li>
            <?php endif; ?>

            <li class="sidebar-item">
                <a
                    href="<?= base_url($menu['url']) ?>"
                    class="sidebar-link <?= $isActive ? 'active' : '' ?>"
                    <?= $isActive ? 'aria-current="page"' : '' ?>>
                    <img
                        src="<?= base_url('public/assets/icon/sidebar/' . $menu['icon']) ?>"
                        alt=""
                        aria-hidden="true"
                        onerror="this.style.visibility = 'hidden'">
                    <span><?= esc($menu['title']) ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <div class="sidebar-footer">
        <!-- Ganti href dengan URL halaman Goals yang digunakan. -->
        <a href="#" class="sidebar-link">
            <img
                src="<?= base_url('public/assets/icon/sidebar/icon-log-out.svg') ?>"
                alt=""
                aria-hidden="true">
            <span>Back To Goals</span>
        </a>
    </div>
</aside>
