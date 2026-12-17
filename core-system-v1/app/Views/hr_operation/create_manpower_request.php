<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<?php
// Sample options until master data is connected. Controller can override each list.
$selectFields = [
    'company' => $companies ?? [],
    'work_location' => $work_locations ?? [],
    'job_title' => $job_titles ?? [],
    'department' => $departments ?? [],
    'job_level' => $job_levels ?? [],
    'reason_for_request' => $reasons ?? [],
    'employee_status' => $employee_statuses ?? [],
    'gender' => $genders ?? ['Male' => 'Male', 'Female' => 'Female', 'Any' => 'Any'],
    'marital_status' => $marital_statuses ?? ['Single' => 'Single', 'Married' => 'Married', 'Any' => 'Any'],
];
$renderSelect = static function ($name, $label) use ($selectFields) {
?>
    <label class="mrf-label" for="<?= esc($name, 'attr') ?>"><?= esc($label) ?></label>
    <select class="form-select mrf-input" name="<?= esc($name, 'attr') ?>" id="<?= esc($name, 'attr') ?>">
        <option value="">Choose your option</option>
        <?php foreach ($selectFields[$name] ?? [] as $value => $text): ?>
            <option value="<?= esc((string) $value, 'attr') ?>" <?= (string) old($name) === (string) $value ? 'selected' : '' ?>><?= esc($text) ?></option>
        <?php endforeach; ?>
    </select>
<?php
};
$renderInput = static function ($name, $label, $placeholder = 'Input...', $type = 'text', $min = null) {
?>
    <label class="mrf-label" for="<?= esc($name, 'attr') ?>"><?= esc($label) ?></label>
    <input class="form-control mrf-input" id="<?= esc($name, 'attr') ?>" name="<?= esc($name, 'attr') ?>" type="<?= esc($type, 'attr') ?>" placeholder="<?= esc($placeholder, 'attr') ?>" value="<?= old($name, '', 'attr') ?>" <?= $min !== null ? 'min="' . (int) $min . '"' : '' ?>>
<?php
};
?>
<style>
    .wrapper .main:has(.mrf-create),
    .main>main:has(.mrf-create) {
        background: #18191B !important;
        min-width: 0;
    }

    .main>main:has(.mrf-create) {
        flex-shrink: 0;
    }

    .main>main:has(.mrf-create)>.container-fluid {
        min-width: 0;
        max-width: 100%;
    }

    .mrf-create {
        color: #EDEEF0;
        min-width: 0;
        min-height: calc(100vh - 100px);
        padding-bottom: 104px;
    }

    .mrf-create .mrf-header {
        text-align: center;
        margin-bottom: 24px;
    }

    .mrf-create .mrf-header h1 {
        font-size: 23px;
        font-weight: 600;
        margin: 0 0 3px;
    }

    .mrf-create .mrf-muted {
        color: #A9ADB7;
        font-size: 13px;
    }

    .mrf-create .mrf-body {
        width: 100%;
        max-width: 720px;
        margin: 0 auto;
    }

    .mrf-create .mrf-panel {
        background: #161717;
        border: 1px solid #292B30;
        border-radius: 8px;
        padding: 15px;
    }

    .mrf-create .mrf-section+.mrf-section {
        border-top: 1px solid #292B30;
        margin-top: 18px;
        padding-top: 20px;
    }

    .mrf-create .mrf-section h2 {
        font-size: 17px;
        font-weight: 500;
        margin: 0 0 14px;
    }

    .mrf-create .mrf-label {
        display: block;
        font-size: 14px;
        font-weight: 400;
        color: #EDEEF0;
        line-height: 1.5;
        margin-bottom: 6px;
    }

    .mrf-create .mrf-input {
        width: 100%;
        min-width: 0;
        height: 46px;
        padding: 10px 14px;
        background-color: #161717;
        border: 1px solid #292B30;
        border-radius: 13px;
        color: #EDEEF0;
        font-size: 14px;
        color-scheme: dark;
    }

    .mrf-create .mrf-input::placeholder {
        color: #A9ADB7;
        opacity: 1;
    }

    .mrf-create select.mrf-input {
        appearance: none;
        -webkit-appearance: none;
        padding-right: 34px;
        background-repeat: no-repeat;
        background-position: right 14px center;
        background-size: 16px 16px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 16 16'%3E%3Cpath d='m4 6 4 4 4-4' fill='none' stroke='%23A9ADB7' stroke-width='1.5' stroke-linecap='round'/%3E%3C/svg%3E");
    }

    .mrf-create select.mrf-input:invalid,
    .mrf-create select.mrf-input:has(option[value='']:checked) {
        color: #A9ADB7;
    }

    .mrf-create select option {
        color: #EDEEF0;
        background: #161717;
    }

    .mrf-create .mrf-input:focus {
        border-color: #2C65EB;
        box-shadow: none;
        outline: none;
    }

    .mrf-create .mrf-editor {
        height: 140px;
        resize: vertical;
    }

    .mrf-create .note-editor.note-frame {
        border: 1px solid #292B30 !important;
        border-radius: 10px !important;
        background: #161717 !important;
        overflow: hidden;
    }

    .mrf-create .note-toolbar,
    .mrf-create .note-editable {
        background: #161717 !important;
    }

    .mrf-create .note-toolbar {
        border-bottom: 0 !important;
        padding: 8px 10px 0;
    }

    .mrf-create .note-toolbar .note-btn {
        background: transparent;
        border-color: transparent;
        color: #EDEEF0;
        padding: 4px 7px;
        box-shadow: none;
    }

    .mrf-create .note-toolbar .note-btn:hover,
    .mrf-create .note-toolbar .note-btn.active {
        background: #292B30;
    }

    .mrf-create .note-editable {
        color: #EDEEF0;
        padding: 10px;
        font-size: 14px;
    }

    .mrf-create .note-statusbar {
        display: none;
    }

    .mrf-create .note-placeholder {
        color: #A9ADB7 !important;
    }

    .mrf-create .mrf-upload {
        position: relative;
        display: flex;
        align-items: center;
        cursor: pointer;
        color: #A9ADB7;
        overflow: hidden;
    }

    .mrf-create .mrf-upload input {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
    }

    .mrf-create .mrf-upload:focus-within {
        border-color: #2C65EB;
    }

    .mrf-create .mrf-upload span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .mrf-create .mrf-footer {
        position: fixed;
        bottom: 0;
        left: 200px;
        right: 0;
        z-index: 1001;
        background: #161717;
        border-top: 1px solid #292B30;
        padding: 18px 32px;
    }

    .mrf-create .mrf-btn {
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13px;
        font-weight: 500;
    }

    .mrf-create .mrf-cancel {
        background: transparent;
        border: 1px solid #292B30;
        color: #A9ADB7;
    }

    .mrf-create .mrf-submit {
        min-width: 138px;
        background: #2C65EB;
        border: 1px solid #2C65EB;
        color: #fff;
    }

    .mrf-create .mrf-submit:hover {
        background: #2459D6;
        border-color: #2459D6;
        color: #fff;
    }

    @media (max-width: 768px) {
        .mrf-create .mrf-footer {
            left: 0;
            padding: 14px 16px;
        }
    }

    @media (max-width: 575px) {
        .mrf-create .mrf-panel {
            padding: 12px;
        }

        .mrf-create .mrf-header h1 {
            font-size: 20px;
        }

    }
</style>

<div class="row">
    <div class="col-12 mrf-create">
        <header class="mrf-header">
            <h1>Create Manpower Request</h1>
            <p class="mrf-muted mb-0">Enter manpower details to request</p>
        </header>

        <form id="mrfForm" method="post" enctype="multipart/form-data" action="<?= esc($submitUrl ?? base_url('Manpower/store'), 'attr') ?>">
            <?= csrf_field() ?>
            <div class="mrf-body pb-5">
                <div class="card mrf-panel">
                    <section class="mrf-section">
                        <h2>General Information</h2>
                        <div class="row g-3">
                            <div class="col-12 col-sm-6"><?php $renderSelect('company', 'Company'); ?></div>
                            <div class="col-12 col-sm-6"><?php $renderSelect('work_location', 'Work location'); ?></div>
                            <div class="col-12 col-sm-6"><?php $renderSelect('job_title', 'Job title'); ?></div>
                            <div class="col-12 col-sm-6"><?php $renderSelect('department', 'Department'); ?></div>
                            <div class="col-12 col-sm-6"><?php $renderSelect('job_level', 'Job level'); ?></div>
                            <div class="col-12 col-sm-6"><?php $renderInput('expected_join', 'Expected join', 'dd/mm/yyyy', 'date'); ?></div>
                            <div class="col-12"><?php $renderSelect('reason_for_request', 'Reason for request'); ?></div>
                        </div>
                    </section>
                    <section class="mrf-section">
                        <h2>Qualifications</h2>
                        <div class="row g-3">
                            <div class="col-12 col-sm-6"><?php $renderSelect('employee_status', 'Employee status'); ?></div>
                            <div class="col-12 col-sm-6"><?php $renderInput('duration', 'Duration (Month)', 'Enter details...', 'number', 1); ?></div>
                            <div class="col-12 col-sm-6"><?php $renderSelect('gender', 'Gender'); ?></div>
                            <div class="col-12 col-sm-6"><?php $renderSelect('marital_status', 'Marital status'); ?></div>
                            <div class="col-12 col-sm-6"><?php $renderInput('minimum_age', 'Minimum age (Year)', 'Input...', 'number', 0); ?></div>
                            <div class="col-12 col-sm-6"><?php $renderInput('maximum_age', 'Maximum age (Year)', 'Input...', 'number', 0); ?></div>
                            <div class="col-12 col-sm-6"><?php $renderInput('education', 'Education', 'Enter details...'); ?></div>
                            <div class="col-12 col-sm-6"><?php $renderInput('major', 'Major', 'Enter details...'); ?></div>
                            <div class="col-12 col-sm-6"><?php $renderInput('experience_area', 'Experience Area'); ?></div>
                            <div class="col-12 col-sm-6"><?php $renderInput('total_experience', 'Total Experience'); ?></div>
                            <div class="col-12">
                                <label class="mrf-label" for="additional_requirements">Additional Requirements</label>
                                <textarea class="form-control mrf-input mrf-editor" id="additional_requirements" name="additional_requirements" placeholder="Input..."><?= old('additional_requirements') ?></textarea>
                            </div>
                            <div class="col-12">
                                <label class="mrf-label" for="job_description">Job description</label>
                                <textarea class="form-control mrf-input mrf-editor" id="job_description" name="job_description" placeholder="Input..."><?= old('job_description') ?></textarea>
                            </div>
                            <div class="col-12">
                                <label class="mrf-label" for="organization_chart">Upload organization chart</label>
                                <div class="mrf-input mrf-upload">
                                    <span id="mrfFileName">Upload file</span>
                                    <input type="file" name="organization_chart" id="organization_chart" accept=".pdf,application/pdf" aria-describedby="mrfFileHelp">
                                </div>
                                <small id="mrfFileHelp" class="mrf-muted d-block mt-1" style="font-size:11px;">PDF only, max. 10 MB</small>
                                <small id="mrfFileError" class="text-danger d-block" role="alert"></small>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
            <div class="mrf-footer d-flex justify-content-end gap-3">
                <a class="btn mrf-btn mrf-cancel" href="<?= base_url('ManpowerRequest') ?>">Cancel</a>
                <button class="btn mrf-btn mrf-submit" type="submit">Submit</button>
            </div>
        </form>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (window.jQuery && jQuery.fn.summernote) {
            jQuery('.mrf-editor').summernote({
                placeholder: 'Input...',
                height: 95,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['view', ['undo', 'redo']]
                ]
            });
        }
        const fileInput = document.getElementById('organization_chart');
        const fileName = document.getElementById('mrfFileName');
        const fileError = document.getElementById('mrfFileError');
        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            fileError.textContent = '';
            this.setCustomValidity('');
            fileName.textContent = file ? file.name : 'Upload file';
            if (!file) return;
            if (!/\.pdf$/i.test(file.name) || (file.type && file.type !== 'application/pdf') || file.size > 10 * 1024 * 1024) {
                const message = 'Please select a PDF file up to 10 MB.';
                this.setCustomValidity(message);
                fileError.textContent = message;
            }
        });
        const minAge = document.getElementById('minimum_age');
        const maxAge = document.getElementById('maximum_age');

        function checkAge() {
            maxAge.setCustomValidity(minAge.value !== '' && maxAge.value !== '' && Number(maxAge.value) < Number(minAge.value) ? 'Maximum age must be greater than or equal to minimum age.' : '');
        }
        minAge.addEventListener('input', checkAge);
        maxAge.addEventListener('input', checkAge);
        checkAge();
    });
</script>
<?= $this->endSection() ?>