<style>
    .hris-navbar {
        box-sizing: border-box;
        height: var(--hris-header-height, 67px);
        background-color: #161717;
        border-bottom: 1px solid var(--Border, #292B30);
    }

    .base-content {
        display: inline-block;
        background: #16171B !important;
        /* bg utama card */
        border-radius: 8px;
        padding: 4px 6px;
        /* lebih rapat */
    }

    .content {
        display: flex;
    }

    .kategori-items-active {
        color: #fff;
        font-weight: 600;
        font-size: 13px;
        /* perkecil ukuran font */
        padding: 6px 10px;
        background: linear-gradient(180deg, #222126, #111115);
        border-radius: 6px;
        text-decoration: none;
        border: 1px solid #FFFFFF33;
    }

    .kategori-items-deactive {
        color: #808692;
        font-size: 13px;
        /* sama kecil */
        padding: 6px 10px;
        text-decoration: none;
        transition: 0.2s;
    }

    .kategori-items-deactive:hover {
        color: #fff;
    }

    /* Posisi floating pojok kanan atas */
    .modal-dialog-notif-top-end {
        position: fixed;
        top: 20px;
        right: 20px;
        /* sebelumnya mungkin 0 atau terlalu kecil */
        margin: 0;
        pointer-events: none;
        max-width: calc(100% - 40px);
        /* cegah overflow ke kanan */
    }

    .modal-dialog-notif-top-end .modal-content {
        pointer-events: auto;
    }

    /* Styling modal */
    #notifModal .modal-content {
        width: 428px !important;
        background: #151418 !important;
        border: 1px solid #FFFFFF1A !important;
        border-radius: 12px;
        padding: 20px;
    }
</style>


<nav class="navbar hris-navbar navbar-expand px-4 py-0">
    <form action="#" class="d-none d-sm-inline-block">

    </form>
    <!-- <button class="toggle-btn" type="button">
        <img src="<?= base_url('public/assets/icon/sidebar/icon-open-sidebar.svg') ?>" class="default-icon" />
        <img src="<?= base_url('public/assets/icon/sidebar/icon-close-sidebar.svg') ?>" class="active-icon" />

    </button> -->
    <!-- <div class="title-admin">
        <span>Dashboard</span>
    </div> -->
    <div class="title-admin">
        <span><?= !empty($isHrisDashboard)
            ? 'Strategic Manpower Administration &amp; Resource Tracking'
            : esc($title ?? $side_title ?? 'Dashboard') ?></span>
    </div>

    <div class="navbar-collapse collapse">
        <?php
        $month = date('Y-m');
        $uri = service('uri');
        $segment1 = strtolower($uri->getSegment(1));
        $active = 'home';
        if ($segment1 == "") {
            $active = $active;
        } else {
            $active = $segment1;
        }
        ?>

        <?php if (!empty($isHrisDashboard) || ($title ?? '') === 'Dashboard') { ?>
            <ul class="navbar-nav ms-auto">
                <?php if (empty($isHrisDashboard)): ?>
                <li class="nav-item filter-date">
                    <div
                        data-bs-toggle="modal"
                        data-bs-target="#searchModalSCM"
                        style="width:40px;height:40px; border:1px solid #FFFFFF29;border-radius:5px;display:flex;justify-content:center;align-items:center;cursor:pointer;">
                        <img src="<?= base_url('public/assets/icon/navbar/search.svg') ?>" alt="search"
                            style="width:18px;height:18px;object-fit:contain;" />
                    </div>
                </li>
                <?php endif; ?>
                <li class="nav-item filter-date">
                    <div data-bs-toggle="modal" data-bs-target="#notifModal" style="width:40px;height:40px; border:1px solid #FFFFFF29;border-radius:5px;display:flex;justify-content:center;align-items:center;cursor:pointer;">
                        <?php if (!empty($notif)): ?>
                            <img src="<?= base_url('public/assets/icon/navbar/ic-notif-active.svg') ?>" alt="notif"
                                style="width:19px; height:19px; object-fit:contain;" />
                        <?php else: ?>
                            <img src="<?= base_url('public/assets/icon/navbar/icon-notif.svg') ?>" alt="notif"
                                style="width:18px;height:18px;object-fit:contain;" />
                        <?php endif; ?>
                    </div>
                </li>
            </ul>
        <?php } ?>
    </div>
</nav>

<style>
    .month-btn.active {
        background: white !important;
        color: #0E0E0F !important;
        font-weight: bold;
    }

    #searchModalSCM #searchInput:focus {
        background-color: transparent;
        color: #fff;
        outline: none;
    }

    /* Fade animation */
    .fade-in {
        animation: fadeIn .3s ease forwards;
    }

    .fade-out {
        animation: fadeOut .3s ease forwards;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(5px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeOut {
        from {
            opacity: 1;
            transform: translateY(0);
        }

        to {
            opacity: 0;
            transform: translateY(5px);
        }
    }

    /* Spinner */
    .loader {
        border: 3px solid #333;
        border-top: 3px solid #ffffff;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        animation: spin 0.6s linear infinite;
        display: inline-block;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }
</style>


<div class="modal fade" id="searchModalSCM" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content p-3"
            style="background-color: transparent !important;box-shadow: none; ">
            <div class="modal-body">
                <div class="card" style="background: #161616; border: 1px solid #FFFFFF1A; border-radius: 10px; padding: 12px;">
                    <div class="title-btn d-flex align-items-center justify-content-between">
                        <div>
                            <span style="font-size: 12px; font-weight: 400; color: #fff;">Advanced Search</span>
                        </div>
                        <button
                            type="submit"
                            style="background:#6E1EFA; border:none; color:#fff; font-size:10px; font-weight:500; padding:8px 18px; border-radius:5px;">
                            Search
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
