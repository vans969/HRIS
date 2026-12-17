<style>
    .content-wrapper {
        padding-right: 18px;
        padding-left: 20px;
    }

    .content-inner {
        height: 100%;
        padding-top: 12px;
    }

    .profile-body {
        padding-top: 12px;
    }

    /* AVATAR */
    .avatar-circle {
        width: 110px;
        height: 110px;
        border-radius: 100%;
        background: #7C35FA;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 34px;
        font-weight: 500;
        color: #fff;
    }

    /* BUTTONS NEXT TO AVATAR */
    .btn-upload {
        background: transparent;
        border: 1px solid #FFFFFF29;
        color: #FFFFFF;
        padding: 12px 16px;
        border-radius: 5px;
        font-size: 14px;
        font-weight: 400;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-upload:hover {
        background: #2a2a2a;
    }

    .btn-delete {
        background: #BB114A33;
        border: 1px solid #FFFFFF29;
        color: #FFFFFF;
        padding: 12px 16px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 400;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-delete:hover {
        background: #4a1d2e;
    }

    /* FORM */
    .form-label {
        font-size: 14px;
        font-weight: 400;
        color: #FFFFFF;
        margin-bottom: 6px;
    }

    .form-input {
        width: 100%;
        height: 48px;
        background: #151418;
        border: 1px solid #DEE6ED1A;
        color: #fff;
        padding: 12px;
        border-radius: 4px;
    }

    .form-input:focus {
        outline: none;
        border-color: #7C3AED;
    }

    /* SAVE BUTTON */
    .btn-save {
        background: #6E1EFA;
        color: #FFFFFF;
        font-size: 14px;
        font-weight: 400;
        padding: 12px 16px;
        border-radius: 5px;
        border: 1px solid #FFFFFF29;
    }
</style>
<?php
$initialName = !empty($user['nama_user'])
    ? strtoupper(substr(trim($user['nama_user']), 0, 2))
    : 'US';
?>
<div class="content-inner h-100">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-start">
                <div class="header-dashboard">
                    <div style="font-size: 22px; color: #FFFF; font-weight: 500;">
                        Edit Profile
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr class="line-class" style="margin: 0; margin-top: 8px;">
    <div class="profile-body" style="margin-top: 18px;">
        <form action="<?= base_url('UserProfile/save') ?>" method="post" enctype="multipart/form-data">

            <div class="d-flex align-items-center gap-2" style="margin-bottom: 28px;">
                <div id="avatarWrapper">
                    <?php if (!empty($user['profile_image'])): ?>
                        <img src="<?= base_url('UserProfile/image/' . $user['id_user']) ?>" class="avatar-circle" alt="Profile Image">
                    <?php else: ?>
                        <div class="avatar-circle"><?= esc($initialName) ?></div>
                    <?php endif; ?>
                </div>
                <div class="d-flex gap-2">
                    <input type="file" name="profile_image" id="profile_image" accept="image/*" hidden>
                    <button type="button" class="btn-upload" onclick="document.getElementById('profile_image').click()">
                        Upload New Picture
                    </button>
                    <input type="hidden" name="remove_image" id="remove_image" value="0">
                    <button type="button" class="btn-delete" id="btnDeleteImage">Delete Picture</button>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="nama_user" class="form-input" value="<?= isset($user['nama_user']) ? esc($user['nama_user']) : '' ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-input" value="<?= isset($user['email']) ? esc($user['email']) : '' ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="no_hp" class="form-input" value="<?= isset($user['no_hp']) ? esc($user['no_hp']) : '' ?>">
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12 text-end">
                    <button type="submit" class="btn-save">Save Profile</button>
                </div>
            </div>
        </form>

    </div>

</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnDeleteImage = document.getElementById('btnDeleteImage');
        const removeImageInput = document.getElementById('remove_image');
        const avatarWrapper = document.getElementById('avatarWrapper');
        const profileImageInput = document.getElementById('profile_image');

        btnDeleteImage.addEventListener('click', function() {
            removeImageInput.value = '1';
            profileImageInput.value = '';

            avatarWrapper.innerHTML = '<div class="avatar-circle"><?= esc($initialName) ?></div>';
        });

        profileImageInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                removeImageInput.value = '0';

                const reader = new FileReader();
                reader.onload = function(e) {
                    avatarWrapper.innerHTML = '<img src="' + e.target.result + '" class="avatar-circle" alt="Profile Image">';
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });
</script>