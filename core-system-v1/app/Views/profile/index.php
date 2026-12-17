<?= $this->extend('layout/template') ?>

<?= $this->section('content'); ?>

<style>
    .card-profile {
        background-color: #151418;
        border-radius: 10px;
        padding: 28px;
        margin-top: 28px;
    }
</style>

<div class="page-header d-print-none">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-start">
                <div class="header-dashboard">
                    <div style="font-size: 22px; color: #FFFF; font-weight: 500; line-height: 1.2;">
                        Personal Info
                    </div>

                    <div style="font-size: 16px; color: #858585; font-weight: 400; margin-top: 2px;">
                        Manage your account Profile and preference.
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr class="line-class" style="margin: 0; margin-top: 18px;">
    <div class="col-12" style="margin-top: 18px;">
        <div class="card-profile">
            <div class="row h-100">

                <!-- SIDEBAR -->
                <div class="col-3 sidebar-wrapper">
                    <?= view('profile/v_side_profile'); ?>
                </div>

                <!-- CONTENT -->
                <div class="col-9 content-wrapper">
                    <?php
                    if ($type == 'edit_profile') {
                        echo view('profile/v_edit_profile');
                    } elseif ($type == 'change_password') {
                        echo view('profile/v_change_password');
                    } elseif ($type == 'settings') {
                        echo view('profile/v_settings');
                    } elseif ($type == 'access') {
                        echo view('profile/v_access');
                    }
                    ?>
                </div>

            </div>
        </div>
    </div>
</div>


<?= $this->endSection(); ?>