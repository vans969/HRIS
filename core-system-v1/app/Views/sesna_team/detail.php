<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<?php
$e = $employee;
$left = ['employee_id' => 'Employee ID', 'job_title' => 'Job title', 'division' => 'Division', 'department' => 'Department', 'email' => 'Email', 'phone' => 'Phone number'];
$right = ['birth_date' => 'Birth date', 'gender' => 'Gender', 'marital_status' => 'Marital status', 'npwp' => 'NPWP', 'join_date' => 'Join date', 'working_period' => 'Working period'];
$fields = ['name' => ['Name', 'text'], 'employee_id' => ['Employee ID', 'text'], 'department' => ['Department', ['IEPS']], 'division' => ['Division', ['ITSD']], 'email' => ['Email', 'email'], 'phone' => ['Phone number', 'tel'], 'job_title' => ['Job title', 'text'], 'join_date' => ['Join date', 'date'], 'birth_date' => ['Birth date', 'date'], 'gender' => ['Gender', ['Laki-laki', 'Perempuan']], 'marital_status' => ['Marital status', ['Single', 'Married']]];
?>
<style>
    .wrapper .main:has(.team-detail),
    .main>main:has(.team-detail) {
        background: #18191B !important;
        min-width: 0;
        flex-shrink: 1;
    }

    .main>main:has(.team-detail)>.container-fluid {
        width: 100%;
        max-width: 100%;
        min-width: 0;
    }

    .team-detail {
        color: #EDEEF0;
        min-width: 0;
        padding-bottom: 56px;
    }

    .team-detail .td-back {
        color: #EDEEF0;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
    }

    .team-detail .td-name {
        font-size: 22px;
        font-weight: 600;
        margin: 30px 0 22px;
        overflow-wrap: anywhere;
    }

    .team-detail .td-panel {
        background: #161717;
        border-radius: 8px;
        padding: 22px;
    }

    .team-detail .td-heading {
        font-size: 16px;
        font-weight: 500;
        margin: 0;
    }

    .team-detail .td-edit {
        background: transparent;
        color: #EDEEF0;
        border: 1px solid #292B30;
        border-radius: 5px;
        width: 28px;
        height: 28px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .team-detail .td-edit:hover {
        background: #2A2A30;
    }

    .team-detail .td-personal-grid {
        display: grid;
        grid-template-columns: minmax(0, 18%) minmax(0, 1fr) minmax(0, 1fr);
        gap: 24px;
        align-items: start;
    }

    .team-detail .td-personal-grid>div {
        min-width: 0;
    }

    .team-detail .td-photo {
        aspect-ratio: 186 / 225;
        width: 100%;
        max-width: 240px;
        border-radius: 9px;
        background: #D5D8DC;
        overflow: hidden;
        display: block;
    }

    .team-detail .td-photo img,
    .team-detail .td-photo svg {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .team-detail .td-info {
        display: grid;
        grid-template-columns: minmax(90px, 34%) 12px minmax(0, 1fr);
        align-items: center;
        min-height: 39px;
        border-bottom: 1px solid #292B30;
        gap: 4px;
        padding: 8px 0;
        font-size: 13px;
    }

    .team-detail .td-label,
    .team-detail .td-colon {
        color: #A9ADB7;
        font-size: 12px;
    }

    .team-detail .td-value {
        overflow-wrap: anywhere;
    }

    .team-detail .td-modal {
        background: #161717;
        color: #EDEEF0;
        border: 1px solid #292B30;
        border-radius: 8px;
    }

    .team-detail .td-modal .form-label {
        font-size: 14px;
        margin-bottom: 5px;
    }

    .team-detail .td-modal .form-control,
    .team-detail .td-modal .form-select {
        background-color: #161717;
        border: 1px solid #292B30;
        color: #EDEEF0;
        border-radius: 12px;
        min-height: 44px;
        font-size: 14px;
        color-scheme: dark;
    }

    .team-detail .td-modal .form-select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath d='m3 6 5 5 5-5' fill='none' stroke='%23A9ADB7' stroke-width='1.5'/%3E%3C/svg%3E");
    }

    .team-detail .td-modal .form-control::placeholder {
        color: #A9ADB7;
    }

    .team-detail .td-modal .form-control:focus,
    .team-detail .td-modal .form-select:focus {
        border-color: #2C65EB;
        box-shadow: none;
    }

    .team-detail .td-modal .form-control::file-selector-button {
        background: transparent;
        color: #A9ADB7;
        border: 0;
    }

    .team-detail .td-muted {
        color: #A9ADB7;
        font-size: 12px;
    }

    .team-detail .td-submit {
        background: #2C65EB;
        border: 1px solid #2C65EB;
        color: #fff;
        border-radius: 9px;
        min-width: 94px;
        padding: 10px 18px;
        font-size: 13px;
    }

    .team-detail .td-cancel {
        background: transparent;
        color: #A9ADB7;
        border: 0;
        font-size: 13px;
        padding: 10px 18px;
    }

    @media(max-width:991px) {
        .team-detail .td-personal-grid {
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 20px;
        }

        .team-detail .td-photo-column {
            grid-column: 1 / -1;
        }
    }

    @media(max-width:575px) {
        .team-detail .td-panel {
            padding: 16px;
        }

        .team-detail .td-personal-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 16px;
        }

        .team-detail .td-photo {
            max-width: 186px;
        }
    }
</style>
<div class="row">
    <section class="col-12 team-detail">
        <a class="td-back d-inline-flex align-items-center gap-1" href="<?= base_url('SesnaTeam') ?>">
            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" aria-hidden="true">
                <path d="M8 2 4 6l4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg> Back
        </a>
        <h1 class="td-name text-uppercase" id="tdName"><?= esc($e['name']) ?></h1>
        <section class="td-panel">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="td-heading">Personal Info</h2>
                <button type="button" class="td-edit" data-bs-toggle="modal" data-bs-target="#editTeamModal" aria-label="Edit personal info">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="M12 5H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-7" />
                        <path d="m16 3 5 5-11 11H5v-5L16 3Z" transform="translate(2 -2) scale(.85)" />
                    </svg>
                </button>
            </div>
            <div class="td-personal-grid">
                <div class="td-photo-column">
                    <div class="td-photo" id="tdPhoto">
                        <?php if (!empty($e['photo'])): ?>
                            <img src="<?= esc($e['photo'], 'attr') ?>" alt="Employee photo">
                        <?php else: ?>
                            <svg viewBox="0 0 186 225" preserveAspectRatio="xMidYMid slice" role="img" aria-label="No employee photo">
                                <rect width="186" height="225" fill="#D5D8DC" />
                                <ellipse cx="93" cy="100" rx="35" ry="40" fill="#747D82" />
                                <ellipse cx="93" cy="231" rx="73" ry="80" fill="#747D82" />
                            </svg>
                        <?php endif; ?>
                    </div>
                </div>
                <?php foreach ([$left, $right] as $group): ?>
                    <div class="td-info-column">
                        <?php foreach ($group as $key => $label): ?>
                            <div class="td-info">
                                <span class="td-label"><?= esc($label) ?></span><span class="td-colon">:</span>
                                <span class="td-value" data-info="<?= esc($key, 'attr') ?>"><?= esc($e[$key] ?? '-') ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <div class="modal fade" id="editTeamModal" tabindex="-1" aria-labelledby="editTeamTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width:660px;">
                <div class="modal-content td-modal">
                    <form id="editTeamForm" class="d-flex flex-column overflow-hidden">
                        <div class="modal-body p-3 p-sm-4">
                            <h2 class="h6 mb-1" id="editTeamTitle">Edit Personal Info</h2>
                            <p class="td-muted mb-4">Update employee information.</p>
                            <div class="row g-3">
                                <?php foreach ($fields as $key => [$label, $type]): ?>
                                    <div class="col-12 <?= $key === 'marital_status' ? '' : 'col-sm-6' ?>">
                                        <label class="form-label" for="edit_<?= esc($key, 'attr') ?>"><?= esc($label) ?></label>
                                        <?php if (is_array($type)): ?>
                                            <?php $options = array_unique(array_filter(array_merge($type, [$e[$key] ?? '']))); ?>
                                            <select class="form-select" name="<?= esc($key, 'attr') ?>" id="edit_<?= esc($key, 'attr') ?>">
                                                <option value="">Choose your option</option>
                                                <?php foreach ($options as $option): ?>
                                                    <option value="<?= esc($option, 'attr') ?>" <?= ($e[$key] ?? '') === $option ? 'selected' : '' ?>><?= esc($option) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        <?php else: ?>
                                            <input class="form-control" id="edit_<?= esc($key, 'attr') ?>" name="<?= esc($key, 'attr') ?>" type="<?= esc($type, 'attr') ?>" value="<?= esc($e[$key] ?? '', 'attr') ?>" placeholder="Enter details..." <?= in_array($key, ['name', 'employee_id'], true) ? 'required' : '' ?>>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                                <div class="col-12">
                                    <label for="edit_photo" class="form-label">Photo</label>
                                    <input class="form-control" type="file" id="edit_photo" name="photo" accept="image/jpeg,image/png,image/webp">
                                    <div class="td-muted mt-1" id="tdPhotoError" role="alert"></div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 p-3 pt-0">
                            <button class="td-cancel" type="button" data-bs-dismiss="modal">Cancel</button>
                            <button class="td-submit" type="submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
<script>
    (function() {
        const form = document.getElementById('editTeamForm');
        const modal = document.getElementById('editTeamModal');
        const photo = document.getElementById('edit_photo');
        const error = document.getElementById('tdPhotoError');
        let employee = <?= json_encode($e, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) ?>;
        let photoUrl = null;

        function formatDate(value, long) {
            if (!value) return '-';
            const parts = value.split('-');
            if (!long) return parts[2] + '/' + parts[1] + '/' + parts[0];
            return new Date(value + 'T00:00:00').toLocaleDateString('en-GB', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
        }

        function period(value) {
            if (!value) return '-';
            const start = new Date(value + 'T00:00:00');
            const now = new Date();
            if (Number.isNaN(start.getTime()) || start > now) return '-';
            let months = (now.getFullYear() - start.getFullYear()) * 12 + now.getMonth() - start.getMonth();
            if (now.getDate() < start.getDate()) months--;
            months = Math.max(0, months);
            const y = Math.floor(months / 12),
                m = months % 12;
            return y + ' ' + (y === 1 ? 'Year' : 'Years') + ' ' + m + ' ' + (m === 1 ? 'Month' : 'Months');
        }

        function render() {
            document.getElementById('tdName').textContent = employee.name;
            document.querySelectorAll('.team-detail [data-info]').forEach(el => {
                const key = el.dataset.info;
                el.textContent = key === 'working_period' ? period(employee.join_date) : key === 'join_date' ? formatDate(employee[key], false) : key === 'birth_date' ? formatDate(employee[key], true) : (employee[key] || '-');
            });
        }
        modal.addEventListener('show.bs.modal', () => {
            Object.keys(employee).forEach(key => {
                const field = form.elements.namedItem(key);
                if (field && field.type !== 'file') field.value = employee[key] || '';
            });
            photo.value = '';
            error.textContent = '';
        });
        form.addEventListener('submit', event => {
            event.preventDefault();
            const file = photo.files[0];
            if (file && (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 5 * 1024 * 1024)) {
                error.textContent = 'Choose a JPG, PNG or WEBP image up to 5 MB.';
                return;
            }
            for (const [key, value] of new FormData(form))
                if (key !== 'photo') employee[key] = value;
            if (file) {
                if (photoUrl) URL.revokeObjectURL(photoUrl);
                photoUrl = URL.createObjectURL(file);
                const img = document.createElement('img');
                img.src = photoUrl;
                img.alt = 'Employee photo';
                document.getElementById('tdPhoto').replaceChildren(img);
            }
            render();
            bootstrap.Modal.getInstance(modal).hide();
        });
        render();
    })();
</script>
<?= $this->endSection() ?>