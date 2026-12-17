<style>
    .setting-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 0;
        border-bottom: 1px solid #FFFFFF14;
    }

    .setting-text {
        display: flex;
        flex-direction: column;
    }

    .setting-title {
        font-size: 15px;
        color: #fff;
        font-weight: 500;
    }

    .setting-desc {
        font-size: 13px;
        color: #9CA3AF;
    }

    /* WRAPPER */
    .switch {
        position: relative;
        display: inline-block;
        width: 42px;
        height: 24px;
    }

    /* Hide default checkbox */
    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    /* Background */
    .slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background-color: #1F1F23;
        /* dark bg seperti gambar 2 */
        border: 1px solid #4B5563;
        /* outline tipis */
        border-radius: 999px;
        transition: all 0.3s ease;
    }

    /* Bulatan */
    .slider:before {
        content: "";
        position: absolute;
        height: 18px;
        width: 18px;
        left: 3px;
        top: 50%;
        transform: translateY(-50%);
        background-color: #9CA3AF;
        /* abu seperti gambar 2 */
        border-radius: 50%;
        transition: all 0.3s ease;
    }

    /* ON = Biru seperti gambar */
    .switch input:checked+.slider {
        background-color: #2563EB;
        /* blue */
        border-color: #2563EB;
    }

    .switch input:checked+.slider:before {
        transform: translate(18px, -50%);
        background-color: #FFFFFF;
    }

    /* SELECT */
    .theme-select {
        background: linear-gradient(180deg, #111115 0%, #222126 100%);
        border: 1px solid #FFFFFF29;
        color: #fff;
        padding: 10px 10px;
        border-radius: 10px;
        width: 112px;
        /* ukuran kotak atas */
    }

    .sleep-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        padding: 20px;
    }

    .sleep-modal-backdrop.show {
        display: flex;
    }

    .sleep-modal {
        width: 100%;
        max-width: 760px;
        background: #111111;
        border: 1px solid #2A2A2A;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.35);
    }

    .sleep-modal-title {
        color: #fff;
        margin-bottom: 4px;
        font-weight: 600;
        font-size: 14px;
    }

    .sleep-modal-subtitle {
        color: #808692;
        margin-bottom: 18px;
        font-weight: 400;
        font-size: 12px;
    }

    .btn-cancel-modal {
        background: transparent;
        border: none;
        color: #A1A1AA;
        font-size: 16px;
        padding: 10px 14px;
    }

    .btn-submit-modal {
        background: linear-gradient(90deg, #5B21F3 0%, #7C3AED 100%);
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 12px 28px;
        font-size: 16px;
        font-weight: 500;
    }

    .btn-submit-modal:hover {
        opacity: 0.95;
    }



    .theme-dropdown {
        position: relative;
    }

    .custom-theme-btn {
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-width: 150px;
        gap: 10px;
        cursor: pointer;
    }

    .theme-arrow {
        width: 12px;
        height: 12px;
        transition: transform 0.3s ease;
    }

    .theme-arrow.rotate {
        transform: rotate(180deg);
    }

    .theme-menu {
        display: none;
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        width: 220px;
        background: #151418;
        border: 1px solid #FFFFFF29;
        border-radius: 6px;
        padding: 10px 0;
        z-index: 999;
    }

    .theme-menu.show {
        display: block;
    }

    .theme-option {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #fff;
        font-size: 15px;
        padding: 10px 18px;
        cursor: pointer;
    }

    .theme-option img {
        width: 16px;
        height: 16px;
        min-width: 16px;
        display: block;
        object-fit: contain;
        flex-shrink: 0;
    }

    .theme-option:hover {
        background: #FFFFFF0A;
    }
</style>

<div class="content-inner h-100">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-start">
                <div class="header-dashboard">
                    <div style="font-size: 22px; color: #FFFF; font-weight: 500;">
                        Setting Notification
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr class="line-class" style="margin: 0; margin-top: 8px;">
    <div class="profile-body" style="margin-top: 18px;">
        <?php foreach ($notification_settings as $item): ?>
            <?php
            $isChecked = (!empty($item['user_notification_id']) && (int)$item['is_enable'] === 1) ? 'checked' : '';
            $isSleep = $item['code'] === 'sleep';
            ?>

            <div class="setting-item">
                <div class="setting-text">
                    <div class="setting-title"><?= esc($item['name']) ?></div>
                    <div class="setting-desc"><?= esc($item['description']) ?></div>
                </div>

                <label class="switch">
                    <input
                        type="checkbox"
                        class="notification-toggle <?= $isSleep ? 'sleep-toggle' : '' ?>"
                        data-id="<?= $item['id'] ?>"
                        data-code="<?= esc($item['code']) ?>"
                        <?= $isChecked ?>>
                    <span class="slider"></span>
                </label>
            </div>

        <?php endforeach; ?>
        <!-- Preferences -->
        <div style="margin-top: 40px;">
            <div style="font-size:18px; color:#fff; font-weight:500; margin-bottom:10px;">
                Setting Preferences
            </div>
            <hr style="border-color:#FFFFFF14;">
        </div>

        <!-- <div class="setting-item">
            <div class="setting-text">
                <div class="setting-title">Theme</div>
                <div class="setting-desc">Personalize the look and feel of your workspace.</div>
            </div>
            <select class="theme-select">
                <option>Dark Mode</option>
                <option>Light Mode</option>
            </select>
        </div> -->

        <div class="setting-item">
            <div class="setting-text">
                <div class="setting-title">Theme</div>
                <div class="setting-desc">Personalize the look and feel of your workspace.</div>
            </div>

            <div class="theme-dropdown" id="themeDropdown">
                <!-- Selected -->
                <button type="button" class="theme-select custom-theme-btn" id="themeDropdownBtn">
                    <span>Dark Mode</span>
                    <img src="<?= base_url('public/icon/profile/ic-arrow.svg'); ?>" alt="dropdown" class="theme-arrow" id="themeArrow">
                </button>

                <!-- Dropdown Menu -->
                <div class="theme-menu" id="themeMenu">
                    <div class="theme-option">
                        <img src="<?= base_url('public/icon/profile/ic-moon.svg') ?>" alt="">
                        <span>Dark Mode</span>
                    </div>

                    <div class="theme-option">
                        <img src="<?= base_url('public/icon/profile/ic-sun.svg') ?>" alt="">
                        <span>Light Mode</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="sleep-modal-backdrop" id="sleepModalBackdrop">
    <div class="sleep-modal">
        <div class="sleep-modal-title">Set Leave Periode</div>
        <div class="sleep-modal-subtitle">Fill out this form to setting access</div>

        <form id="sleepModeForm">
            <input type="hidden" name="notification_type_id" id="sleep_notification_type_id">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label custom-label">Start Date</label>
                    <input type="date" class="form-control custom-form-control" name="start_date" id="start_date">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label custom-label">End Date</label>
                    <input type="date" class="form-control custom-form-control" name="end_date" id="end_date">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label custom-label">Start Time</label>
                    <input type="time" class="form-control custom-form-control" name="start_time" id="start_time">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label custom-label">End Time</label>
                    <input type="time" class="form-control custom-form-control" name="end_time" id="end_time">
                </div>
            </div>

            <div class="d-flex justify-content-end align-items-center gap-3 mt-3">
                <button type="button" class="btn-cancel-modal" id="cancelSleepModal">Cancel</button>
                <button type="submit" class="btn-submit-modal">Submit</button>
            </div>
        </form>
    </div>
</div>
<script>
    let activeSleepToggle = null;

    document.querySelectorAll('.notification-toggle').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const notificationTypeId = this.dataset.id;
            const code = this.dataset.code;
            const isEnable = this.checked ? 1 : 0;

            if (code === 'sleep') {
                activeSleepToggle = this;

                if (isEnable === 1) {
                    document.getElementById('sleep_notification_type_id').value = notificationTypeId;
                    document.getElementById('sleepModalBackdrop').classList.add('show');
                    return;
                }

                updateNotificationSetting(notificationTypeId, 0, this);
                return;
            }

            updateNotificationSetting(notificationTypeId, isEnable, this);
        });
    });

    function updateNotificationSetting(notificationTypeId, isEnable, toggleEl = null) {
        fetch("<?= base_url('UserProfile/updateNotificationSetting') ?>", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded",
                    "X-Requested-With": "XMLHttpRequest"
                },
                body: new URLSearchParams({
                    notification_type_id: notificationTypeId,
                    is_enable: isEnable
                })
            })
            .then(response => response.json())
            .then(res => {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: res.status ? 'success' : 'error',
                    title: res.message,
                    showConfirmButton: false,
                    timer: 2000
                });

                if (!res.status && toggleEl) {
                    toggleEl.checked = !toggleEl.checked;
                }
            })
            .catch(error => {
                console.error(error);

                if (toggleEl) {
                    toggleEl.checked = !toggleEl.checked;
                }

                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: 'Failed to update notification setting',
                    showConfirmButton: false,
                    timer: 2000
                });
            });
    }

    const cancelSleepModal = document.getElementById('cancelSleepModal');
    if (cancelSleepModal) {
        cancelSleepModal.addEventListener('click', function() {
            document.getElementById('sleepModalBackdrop').classList.remove('show');

            if (activeSleepToggle) {
                activeSleepToggle.checked = false;
            }
        });
    }

    const sleepModeForm = document.getElementById('sleepModeForm');
    if (sleepModeForm) {
        sleepModeForm.addEventListener('submit', function(e) {
            e.preventDefault();

            fetch("<?= base_url('UserProfile/updateSleepMode') ?>", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded",
                        "X-Requested-With": "XMLHttpRequest"
                    },
                    body: new URLSearchParams(new FormData(this))
                })
                .then(response => response.json())
                .then(res => {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: res.status ? 'success' : 'error',
                        title: res.message,
                        showConfirmButton: false,
                        timer: 2000
                    });

                    if (res.status) {
                        document.getElementById('sleepModalBackdrop').classList.remove('show');
                    } else if (activeSleepToggle) {
                        activeSleepToggle.checked = false;
                    }
                })
                .catch(error => {
                    console.error(error);

                    if (activeSleepToggle) {
                        activeSleepToggle.checked = false;
                    }

                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'error',
                        title: 'Failed to update sleep mode',
                        showConfirmButton: false,
                        timer: 2000
                    });
                });
        });
    }
</script>


<script>
    const themeDropdownBtn = document.getElementById('themeDropdownBtn');
    const themeMenu = document.getElementById('themeMenu');
    const themeArrow = document.getElementById('themeArrow');

    themeDropdownBtn.addEventListener('click', function(e) {
        e.stopPropagation();

        themeMenu.classList.toggle('show');
        themeArrow.classList.toggle('rotate');
    });

    document.addEventListener('click', function(e) {
        if (!document.getElementById('themeDropdown').contains(e.target)) {
            themeMenu.classList.remove('show');
            themeArrow.classList.remove('rotate');
        }
    });
</script>