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
        padding: 12px 44px 12px 12px;
        border-radius: 4px;
    }

    .form-input:focus {
        outline: none;
        border-color: #7C3AED;
    }

    .btn-save {
        background: #6E1EFA;
        color: #FFFFFF;
        font-size: 14px;
        font-weight: 400;
        padding: 12px 16px;
        border-radius: 5px;
        border: 1px solid #FFFFFF29;
    }

    .password-wrapper {
        position: relative;
    }

    .toggle-password {
        position: absolute;
        top: 50%;
        right: 12px;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: #A1A1AA;
        cursor: pointer;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .toggle-password:hover {
        color: #FFFFFF;
    }

    .toggle-password i {
        font-size: 18px;
    }
</style>

<div class="content-inner h-100">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-start">
                <div class="header-dashboard">
                    <div style="font-size: 22px; color: #FFFF; font-weight: 500;">
                        Change Password
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr class="line-class" style="margin: 0; margin-top: 8px;">

    <div class="profile-body" style="margin-top: 18px;">
        <form action="<?= base_url('UserProfile/changePassword') ?>" method="post" autocomplete="off">
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label">Old Password</label>
                    <div class="password-wrapper">
                        <input type="text" name="old_password" class="form-input" placeholder="Current password" id="old_password">
                        <button type="button" class="toggle-password" data-target="old_password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">New Password</label>
                    <div class="password-wrapper">
                        <input type="password" name="new_password" class="form-input password-block-paste" placeholder="Enter your new password" id="new_password" autocomplete="new-password">
                        <button type="button" class="toggle-password" data-target="new_password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Confirm New Password</label>
                    <div class="password-wrapper">
                        <input type="password" name="confirm_password" class="form-input password-block-paste" placeholder="Confirm password" id="confirm_password" autocomplete="new-password">
                        <button type="button" class="toggle-password" data-target="confirm_password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12 text-end">
                    <button type="submit" class="btn-save">Save Change</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleButtons = document.querySelectorAll('.toggle-password');

        toggleButtons.forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const input = document.getElementById(targetId);
                const icon = this.querySelector('i');

                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('bi-eye');
                    icon.classList.add('bi-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('bi-eye-slash');
                    icon.classList.add('bi-eye');
                }
            });
        });

        const blockedInputs = document.querySelectorAll('.password-block-paste');

        blockedInputs.forEach(input => {
            input.addEventListener('paste', function(e) {
                e.preventDefault();
            });

            input.addEventListener('copy', function(e) {
                e.preventDefault();
            });

            input.addEventListener('cut', function(e) {
                e.preventDefault();
            });

            input.addEventListener('drop', function(e) {
                e.preventDefault();
            });
        });
    });
</script>