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

    /* SWITCH */
    .switch {
        position: relative;
        display: inline-block;
        width: 42px;
        height: 22px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #2a2a2a;
        transition: .3s;
        border-radius: 20px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 16px;
        width: 16px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .3s;
        border-radius: 50%;
    }

    input:checked+.slider {
        background-color: #2563EB;
    }

    input:checked+.slider:before {
        transform: translateX(20px);
    }

    /* SELECT */
    .theme-select {
        background: #151418;
        border: 1px solid #FFFFFF29;
        color: #fff;
        padding: 8px 12px;
        border-radius: 6px;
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
</style>

<div class="profile-body" style="margin-top: 18px;">

    <!-- Notification -->
    <div class="setting-item">
        <div class="setting-text">
            <div class="setting-title">Alarm Detected</div>
            <div class="setting-desc">Receive notifications when system alarms are triggered.</div>
        </div>
        <label class="switch">
            <input type="checkbox" checked>
            <span class="slider"></span>
        </label>
    </div>

    <div class="setting-item">
        <div class="setting-text">
            <div class="setting-title">New Data Created</div>
            <div class="setting-desc">Receive notifications when new data such as sites, devices, or targets are created.</div>
        </div>
        <label class="switch">
            <input type="checkbox" checked>
            <span class="slider"></span>
        </label>
    </div>

    <div class="setting-item">
        <div class="setting-text">
            <div class="setting-title">Data Updated</div>
            <div class="setting-desc">Receive notifications when data such as sites, devices, or targets are updated.</div>
        </div>
        <label class="switch">
            <input type="checkbox" checked>
            <span class="slider"></span>
        </label>
    </div>
    <div class="setting-item">
        <div class="setting-text">
            <div class="setting-title">Sleep Mode</div>
            <div class="setting-desc">Pause all notifications during your leave period.</div>
        </div>
        <label class="switch">
            <input type="checkbox" id="sleepModeToggle">
            <span class="slider"></span>
        </label>
    </div>

    <div class="sleep-modal-backdrop" id="sleepModalBackdrop">
        <div class="sleep-modal">
            <div class="sleep-modal-title">Set Leave Periode</div>
            <div class="sleep-modal-subtitle">Fill out this form to setting access</div>

            <form id="sleepModeForm">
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

    <div class="setting-item">
        <div class="setting-text">
            <div class="setting-title">WhatsApp Notifications</div>
            <div class="setting-desc">Stay informed with real-time alerts sent to your WhatsApp.</div>
        </div>
        <label class="switch">
            <input type="checkbox" checked>
            <span class="slider"></span>
        </label>
    </div>

    <!-- Preferences -->
    <div style="margin-top: 40px;">
        <div style="font-size:18px; color:#fff; font-weight:500; margin-bottom:10px;">
            Setting Preferences
        </div>
        <hr style="border-color:#FFFFFF14;">
    </div>

    <div class="setting-item">
        <div class="setting-text">
            <div class="setting-title">Theme</div>
            <div class="setting-desc">Personalize the look and feel of your workspace.</div>
        </div>
        <select class="theme-select">
            <option>Dark Mode</option>
            <option>Light Mode</option>
        </select>
    </div>

</div>



<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sleepToggle = document.getElementById('sleepModeToggle');
        const modalBackdrop = document.getElementById('sleepModalBackdrop');
        const cancelBtn = document.getElementById('cancelSleepModal');
        const sleepForm = document.getElementById('sleepModeForm');

        if (!sleepToggle || !modalBackdrop || !cancelBtn || !sleepForm) return;

        sleepToggle.addEventListener('change', function() {
            if (sleepToggle.checked) {
                modalBackdrop.classList.add('show');
            } else {
                console.log('Sleep mode OFF');
            }
        });

        cancelBtn.addEventListener('click', function() {
            modalBackdrop.classList.remove('show');
            sleepToggle.checked = false;
        });

        modalBackdrop.addEventListener('click', function(e) {
            if (e.target === modalBackdrop) {
                modalBackdrop.classList.remove('show');
                sleepToggle.checked = false;
            }
        });

        sleepForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;
            const startTime = document.getElementById('start_time').value;
            const endTime = document.getElementById('end_time').value;

            if (!startDate || !endDate || !startTime || !endTime) {
                alert('Semua field wajib diisi');
                return;
            }

            modalBackdrop.classList.remove('show');
            sleepToggle.checked = true;

            console.log('Sleep mode ON', {
                start_date: startDate,
                end_date: endDate,
                start_time: startTime,
                end_time: endTime
            });
        });
    });
</script>