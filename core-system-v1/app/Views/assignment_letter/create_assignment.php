<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<?php
$editAssignment = $editAssignment ?? [];
$isEdit = !empty($editAssignment['id_assignment']);
$assignmentId = (int) ($editAssignment['id_assignment'] ?? 0);
$hasExistingItinerary = $isEdit && !empty($editAssignment['itinerary']);
$existingFileName = $hasExistingItinerary
    ? ($editAssignment['itinerary_name'] ?: basename((string) $editAssignment['itinerary']))
    : '';
$defaultValue = static function ($key, $fallback = '') use ($editAssignment) {
    return $editAssignment[$key] ?? $fallback;
};
$selectedEmployee = $isEdit
    ? (string) old('employee', $defaultValue('employee'))
    : (string) ($current_employee_id ?? session()->get('id_user'));
$selectedProject = (string) old('id_project', $defaultValue('id_project'));
$selectedProjectName = '';
foreach ($projects as $project) {
    if ($selectedProject === (string) $project['id_project']) {
        $selectedProjectName = $project['nama_project'];
        break;
    }
}
$selectedParticipants = old('_assignment_form_submitted')
    ? old('additional_participants', [])
    : ($editAssignment['participant_ids'] ?? []);
$formAction = $isEdit
    ? base_url('AssignmentLetter/updateAssignment/' . $assignmentId)
    : base_url('AssignmentLetter/store');
$cancelUrl = $isEdit
    ? base_url('AssignmentLetter/detail?id=' . $assignmentId)
    : base_url('AssignmentLetter');
$selectedParticipants = is_array($selectedParticipants) ? array_map('strval', $selectedParticipants) : [];
$errors = session()->getFlashdata('errors') ?? [];
?>
<style>
    .main:has(.assignment-create),
    .main>main:has(.assignment-create) {
        background: #18191B !important;
        min-width: 0;
    }

    .main>main:has(.assignment-create)>.container-fluid {
        min-width: 0;
        max-width: 100%;
    }

    .assignment-create {
        --al-bg: #181818;
        --al-border: #292B30;
        --al-text: #EDEEF0;
        --al-muted: #A9ADB7;
        --al-primary: #2C65EB;
        color: var(--al-text);
        padding-top: 4px;
        padding-bottom: 90px;
        min-width: 0;
    }

    .assignment-create [hidden] {
        display: none !important;
    }

    .assignment-create .create-header {
        text-align: center;
        margin-bottom: 21px;
    }

    .assignment-create .create-header h1 {
        font-size: 20px;
        font-weight: 600;
        line-height: 1.3;
        margin: 0 0 2px;
        color: var(--al-text);
    }

    .assignment-create .muted {
        color: var(--al-muted);
        font-size: 12px;
    }


    .assignment-create .create-panel {
        background: var(--al-bg);
        border: 1px solid var(--al-border);
        border-radius: 8px;
        padding: 16px;
    }

    .assignment-create h2 {
        font-size: 15px;
        font-weight: 500;
        line-height: 1.4;
        color: var(--al-text);
        margin: 0 0 12px;
    }

    .assignment-create .create-divider {
        border: 0;
        border-top: 1px solid var(--al-border);
        opacity: 1;
        margin: 15px 0 18px;
    }

    .assignment-create .row {
        --bs-gutter-x: 10px;
        --bs-gutter-y: 11px;
    }

    .assignment-create .form-label {
        display: block;
        color: var(--al-text);
        font-size: 13px;
        font-weight: 400;
        line-height: 1.4;
        margin-bottom: 4px;
    }

    .assignment-create .assignment-purpose-input,
    .assignment-create .form-control,
    .assignment-create .form-select,
    .assignment-create .multi-summary {
        min-height: 41px;
        width: 100%;
        padding: 9px 12px;
        background-color: var(--al-bg);
        border: 1px solid var(--al-border);
        border-radius: 11px;
        color: var(--al-text);
        font-family: inherit;
        font-size: 13px;
        line-height: 1.5;
        box-shadow: none;
        color-scheme: dark;
    }

    .assignment-create .assignment-purpose-input::placeholder,
    .assignment-create .form-control::placeholder,
    .assignment-create .form-select:invalid,
    .assignment-create .multi-summary.is-placeholder {
        color: var(--al-muted);
    }

    .assignment-create .assignment-purpose-input:focus,
    .assignment-create .form-control:focus,
    .assignment-create .form-select:focus,
    .assignment-create .multi-summary:focus-visible {
        border-color: var(--al-primary);
        box-shadow: none;
        outline: none;
    }

    .assignment-create .form-control[readonly] {
        background: #292B30;
        border-color: #292B30;
        color: var(--al-text);
    }

    .assignment-create .form-select {
        appearance: none;
        padding-right: 34px;
        background-repeat: no-repeat;
        background-position: right 13px center;
        background-size: 16px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 16 16'%3E%3Cpath d='m4 6 4 4 4-4' fill='none' stroke='%23A9ADB7' stroke-width='1.5' stroke-linecap='round'/%3E%3C/svg%3E");
    }

    .assignment-create .form-select option {
        background: var(--al-bg);
        color: var(--al-text);
    }

    .assignment-create .form-select.employee-locked {
        background-image: none;
        padding-right: 12px;
        opacity: 1;
        cursor: default;
    }

    .assignment-create .project-option {
        display: block;
        width: 100%;
        padding: 8px 6px;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: var(--al-text);
        text-align: left;
        font-size: 13px;
    }

    .assignment-create .project-option:hover,
    .assignment-create .project-option:focus-visible {
        background: #292B30;
        outline: none;
    }

    .assignment-create .participant-row[hidden],
    .assignment-create .project-option[hidden] {
        display: none !important;
    }

    /* Additional Participants: panel expands below the trigger, not over the form. */
    .assignment-create .multi-select {
        width: 100%;
        min-width: 0;
    }

    .assignment-create .multi-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        cursor: pointer;
        list-style: none;
    }

    .assignment-create .multi-summary::-webkit-details-marker {
        display: none;
    }

    .assignment-create .multi-summary::marker {
        content: '';
    }

    .assignment-create .multi-summary::after {
        content: '';
        flex: 0 0 7px;
        width: 7px;
        height: 7px;
        margin-right: 4px;
        border-right: 1.5px solid var(--al-muted);
        border-bottom: 1.5px solid var(--al-muted);
        transform: translateY(-2px) rotate(45deg);
    }

    .assignment-create .multi-select[open] .multi-summary::after {
        transform: translateY(2px) rotate(225deg);
    }

    .assignment-create .multi-options {
        margin-top: 8px;
        background: var(--al-bg);
        border: 1px solid var(--al-border);
        border-radius: 9px;
        padding: 5px 10px 0;
    }

    .assignment-create .participant-search {
        min-height: 32px;
        padding: 5px 6px;
        font-size: 11px;
        border-color: transparent;
        border-radius: 5px;
        background: transparent;
        margin-bottom: 1px;
    }

    .assignment-create .participant-list {
        max-height: 180px;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #393A40 transparent;
    }

    .assignment-create .participant-row {
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 36px;
        margin: 0;
        padding: 6px 2px;
        border-radius: 4px;
        color: var(--al-muted);
        font-size: 13px;
        line-height: 1.4;
        cursor: pointer;
    }

    .assignment-create .participant-row:hover {
        background: #202125;
        color: var(--al-text);
    }

    .assignment-create .participant-row input {
        appearance: none;
        display: grid;
        place-content: center;
        width: 14px;
        height: 14px;
        flex: 0 0 14px;
        margin: 0;
        border: 1px solid #35363A;
        border-radius: 3px;
        background: transparent;
        cursor: pointer;
    }

    .assignment-create .participant-row input:checked {
        background: var(--al-primary);
        border-color: var(--al-primary);
    }

    .assignment-create .participant-row input:checked::after {
        content: '';
        width: 7px;
        height: 4px;
        border-left: 1.5px solid white;
        border-bottom: 1.5px solid white;
        transform: translateY(-1px) rotate(-45deg);
    }

    .assignment-create .participant-row input:focus-visible {
        outline: 2px solid var(--al-primary);
        outline-offset: 2px;
    }

    .assignment-create .participant-row:has(input:disabled) {
        opacity: .45;
        cursor: not-allowed;
    }

    .assignment-create .participant-row input:disabled {
        cursor: not-allowed;
    }

    .assignment-create .participant-empty {
        padding: 10px 3px;
        color: var(--al-muted);
        font-size: 12px;
    }

    /* Preserve existing Summernote editor and submitted HTML. */
    .assignment-create .note-editor.note-frame {
        margin: 0;
        border: 1px solid var(--al-border) !important;
        border-radius: 8px !important;
        background: var(--al-bg) !important;
        color: var(--al-text);
    }

    .assignment-create .note-toolbar,
    .assignment-create .note-editable,
    .assignment-create .note-dropdown-menu {
        background: var(--al-bg) !important;
        color: var(--al-text) !important;
    }

    .assignment-create .note-toolbar {
        padding: 5px 7px;
        border-bottom: 0 !important;
        border-radius: 8px 8px 0 0;
    }

    .assignment-create .note-toolbar .note-btn-group {
        margin: 0 3px 0 0;
    }

    .assignment-create .note-toolbar .note-btn {
        background: transparent;
        border-color: transparent;
        color: var(--al-text);
        padding: 5px 6px;
        font-size: 12px;
        box-shadow: none;
    }

    .assignment-create .note-toolbar .note-btn:hover,
    .assignment-create .note-toolbar .note-btn.active,
    .assignment-create .note-toolbar .note-btn:focus {
        background: #292B30;
        color: var(--al-text);
    }

    .assignment-create .note-toolbar .note-view-actions {
        float: right;
        margin-right: 0;
    }

    .assignment-create .note-editable {
        border-radius: 0 0 8px 8px;
        font-size: 13px;
        padding: 9px !important;
    }

    .assignment-create .note-placeholder {
        color: var(--al-muted) !important;
        font-size: 13px;
        padding: 9px !important;
    }

    .assignment-create .note-statusbar {
        display: none;
    }

    .assignment-create textarea#assignmentDescription {
        min-height: 125px;
    }

    .assignment-create .note-dropdown-menu a {
        color: var(--al-text);
    }

    .assignment-create .upload-box {
        display: flex;
        align-items: center;
        position: relative;
        cursor: pointer;
        color: var(--al-muted);
        overflow: hidden;
    }

    .assignment-create .upload-box:focus-within {
        border-color: var(--al-primary);
    }

    .assignment-create .upload-box input {
        position: absolute;
        inset: 0;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }

    .assignment-create .upload-box span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .assignment-create .upload-hint {
        display: block;
        margin-top: 4px;
        font-size: 10px;
        color: var(--al-muted);
    }

    .assignment-create .create-footer {
        position: fixed;
        left: var(--al-footer-left, 0px);
        right: var(--al-footer-right, 0px);
        bottom: 0;
        z-index: 1000;
        background: var(--al-bg);
        border-top: 1px solid var(--al-border);
        padding: 17px 35px 12px;
    }

    .assignment-create .create-footer .btn {
        border-radius: 8px;
        padding: 9px 12px;
        min-height: 37px;
        font-size: 12px;
        font-weight: 500;
    }

    .assignment-create .create-footer .btn-primary {
        background: var(--al-primary);
        border-color: var(--al-primary);
        color: #fff;
        min-width: 123px;
    }

    .assignment-create .create-footer .btn-primary:hover,
    .assignment-create .create-footer .btn-primary:focus {
        background: #2459D1;
        border-color: #2459D1;
    }

    .assignment-create .create-footer .btn-outline-secondary {
        color: var(--al-muted);
        border-color: var(--al-border);
    }

    .assignment-create .create-footer .btn-outline-secondary:hover {
        background: #292B30;
        color: var(--al-text);
    }

    @media (max-width: 575.98px) {
        .assignment-create .create-footer {
            padding: 12px 16px;
        }

        .assignment-create .create-header h1 {
            font-size: 18px;
        }

        .assignment-create .create-panel {
            padding: 12px;
        }
    }

    .assignment-create .existing-itinerary {
        min-height: 41px;
        padding: 7px 10px;
        border: 1px solid var(--al-border);
        border-radius: 9px;
        background: #202125;
        font-size: 13px;
        color: var(--al-text);
    }

    .assignment-create .existing-itinerary .btn {
        color: var(--al-text);
        border-color: var(--al-border);
        font-size: 11px;
    }

    #editItineraryModal .modal-content {
        background: #161717;
        color: #EDEEF0;
        border: 1px solid #292B30;
        height: 88vh;
    }

    #editItineraryModal .modal-header {
        border-color: #292B30;
    }

    #editItineraryModal .modal-body {
        padding: 0;
        overflow: hidden;
        flex: 1 1 auto;
        min-height: 0;
    }

    #editItineraryModal iframe {
        width: 100%;
        height: 100%;
        display: block;
        border: 0;
    }
</style>

<section class="container-fluid assignment-create px-2 px-sm-3">
    <header class="create-header">
        <h1><?= $isEdit ? 'Edit Assignment Letter' : 'Create Assignment Letter' ?></h1>
        <p class="muted mb-0"><?= $isEdit ? 'Update your business travel details.' : 'Enter business travel details to request an assignment letter.' ?></p>
    </header>

    <form action="<?= esc($formAction, 'attr') ?>" method="post" enctype="multipart/form-data" id="assignmentForm">
        <?= csrf_field() ?>
        <input type="hidden" name="_assignment_form_submitted" value="1">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <div class="create-panel">
                    <?php if ($errors): ?>
                        <div class="alert alert-danger small" role="alert">
                            <?php foreach ($errors as $error): ?><div><?= esc($error) ?></div><?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <section>
                        <h2>Applicant Details</h2>
                        <div class="row">
                            <div class="col-12 col-sm-6">
                                <label for="employee" class="form-label">Employee</label>
                                <select id="employee" <?= $isEdit ? 'name="employee"' : 'disabled' ?> class="form-select <?= $isEdit ? '' : 'employee-locked' ?>" required>
                                    <?php if ($isEdit): ?><option value="">Choose employee</option><?php endif; ?>
                                    <?php foreach ($employees as $employee): ?>
                                        <?php if (!$isEdit && $selectedEmployee !== (string) $employee['id_user']) continue; ?>
                                        <option value="<?= (int) $employee['id_user'] ?>" data-division="<?= esc($employee['division'] ?? '', 'attr') ?>" <?= $selectedEmployee === (string) $employee['id_user'] ? 'selected' : '' ?>><?= esc($employee['nama_user']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (!$isEdit): ?><input type="hidden" name="employee" value="<?= esc($selectedEmployee, 'attr') ?>"><?php endif; ?>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="division" class="form-label">Division</label>
                                <input id="division" type="text" class="form-control" placeholder="Selected employee's division" readonly>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="participantSearch">Additional Participants</label>
                                <details class="multi-select" id="participantSelect">
                                    <summary class="multi-summary is-placeholder" id="participantTrigger"><span id="participantSummary">Choose your option</span></summary>
                                    <div class="multi-options">
                                        <input type="search" id="participantSearch" class="form-control participant-search" placeholder="Search participant name..." aria-label="Search participants" autocomplete="off">
                                        <div class="participant-list" id="participantList">
                                            <?php foreach ($employees as $employee): ?>
                                                <label class="participant-row">
                                                    <input type="checkbox" name="additional_participants[]" value="<?= (int) $employee['id_user'] ?>" <?= in_array((string) $employee['id_user'], $selectedParticipants, true) ? 'checked' : '' ?>>
                                                    <span><?= esc($employee['nama_user']) ?></span>
                                                </label>
                                            <?php endforeach; ?>
                                            <div id="participantEmpty" class="participant-empty" hidden>No participants found.</div>
                                        </div>
                                    </div>
                                </details>
                            </div>
                        </div>
                    </section>

                    <hr class="create-divider">
                    <section>
                        <h2>Assignment Details</h2>
                        <div class="row">
                            <div class="col-12 col-sm-6">
                                <label for="assignmentPurpose" class="form-label">Purpose</label>
                                <input id="assignmentPurpose" name="purpose" type="text" class="assignment-purpose-input" placeholder="Enter details..." maxlength="255" value="<?= esc(old('purpose', $defaultValue('purpose')), 'attr') ?>" required>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="projectSearch" class="form-label">Project Name</label>
                                <input type="hidden" id="id_project" name="id_project" value="<?= esc($selectedProject, 'attr') ?>">
                                <details class="multi-select" id="projectSelect">
                                    <summary class="multi-summary <?= $selectedProjectName ? '' : 'is-placeholder' ?>" id="projectTrigger">
                                        <span id="projectSummary"><?= esc($selectedProjectName ?: 'Choose your option') ?></span>
                                    </summary>
                                    <div class="multi-options">
                                        <input type="search" id="projectSearch" class="form-control participant-search" placeholder="Search project name..." aria-label="Search projects" autocomplete="off">
                                        <div class="participant-list" id="projectList">
                                            <?php foreach ($projects as $project): ?>
                                                <button type="button" class="project-option" data-id="<?= (int) $project['id_project'] ?>" data-name="<?= esc($project['nama_project'], 'attr') ?>"><?= esc($project['nama_project']) ?></button>
                                            <?php endforeach; ?>
                                            <div id="projectEmpty" class="participant-empty" hidden>No projects found.</div>
                                        </div>
                                    </div>
                                </details>
                            </div>
                            <div class="col-12">
                                <label for="assignmentDescription" class="form-label">Description of Tasks/Activities</label>
                                <textarea id="assignmentDescription" name="description" class="form-control" rows="5" placeholder="Input..." required><?= esc(old('description', $defaultValue('Description'))) ?></textarea>
                            </div>
                            <div class="col-12">
                                <label for="itinerary" class="form-label">Itinerary</label>
                                <?php if ($hasExistingItinerary): ?>
                                    <div class="existing-itinerary d-flex align-items-center justify-content-between gap-2 mb-2">
                                        <span class="text-truncate"><?= esc($existingFileName) ?></span>
                                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editItineraryModal">View PDF</button>
                                            <a class="btn btn-sm btn-outline-secondary" href="<?= esc(base_url('AssignmentLetter/downloadItinerary/' . $assignmentId), 'attr') ?>" download>Download</a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <label class="form-control upload-box" for="itinerary">
                                    <span id="itineraryName" data-placeholder="<?= $hasExistingItinerary ? 'Replace file (optional)' : 'Upload file' ?>"><?= $hasExistingItinerary ? 'Replace file (optional)' : 'Upload file' ?></span>
                                    <input id="itinerary" name="itinerary" type="file" accept=".pdf,application/pdf" <?= $hasExistingItinerary ? '' : 'required' ?>>
                                </label>
                                <small class="upload-hint">PDF only, max. 10 MB<?= $hasExistingItinerary ? ' — Leave empty to keep the existing PDF.' : '' ?></small>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="departure_date" class="form-label">Departure Date</label>
                                <input id="departure_date" name="departure_date" type="date" class="form-control" value="<?= esc(old('departure_date', substr((string) $defaultValue('departure_date'), 0, 10)), 'attr') ?>" required>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="return_date" class="form-label">Return Date</label>
                                <input id="return_date" name="return_date" type="date" class="form-control" value="<?= esc(old('return_date', substr((string) $defaultValue('return_date'), 0, 10)), 'attr') ?>" required>
                            </div>
                            <div class="col-12">
                                <label for="transportation_mode" class="form-label">Transportation Mode</label>
                                <input id="transportation_mode" name="transportation_mode" type="text" class="form-control" placeholder="Enter transportation..." maxlength="100" value="<?= esc(old('transportation_mode', $defaultValue('transportation_mode')), 'attr') ?>" required>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>

        <footer class="create-footer d-flex justify-content-end align-items-center gap-3">
            <a href="<?= esc($cancelUrl, 'attr') ?>" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Update' : 'Submit' ?></button>
        </footer>
    </form>
</section>


<?php if ($hasExistingItinerary): ?>
    <div class="modal fade" id="editItineraryModal" tabindex="-1" aria-labelledby="editItineraryTitle" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-fullscreen-sm-down">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-break" id="editItineraryTitle"><?= esc($existingFileName) ?></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <iframe id="editItineraryFrame" title="Itinerary PDF preview" src="about:blank" data-src="<?= esc(base_url('AssignmentLetter/previewItinerary/' . $assignmentId), 'attr') ?>"></iframe>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const employee = document.getElementById('employee');
        const division = document.getElementById('division');
        const participants = Array.from(document.querySelectorAll('input[name="additional_participants[]"]'));
        const summary = document.getElementById('participantSummary');
        const search = document.getElementById('participantSearch');
        const participantSelect = document.getElementById('participantSelect');
        const participantTrigger = document.getElementById('participantTrigger');
        const participantEmpty = document.getElementById('participantEmpty');
        const projectSelect = document.getElementById('projectSelect');
        const projectSearch = document.getElementById('projectSearch');
        const projectEmpty = document.getElementById('projectEmpty');
        const projectInput = document.getElementById('id_project');
        const projectSummary = document.getElementById('projectSummary');
        const projectTrigger = document.getElementById('projectTrigger');
        const projectOptions = Array.from(projectSelect.querySelectorAll('.project-option'));
        const file = document.getElementById('itinerary');

        function updateParticipants() {
            const primary = employee.value;
            participants.forEach(function(checkbox) {
                if (checkbox.value === primary) checkbox.checked = false;
                checkbox.disabled = checkbox.value === primary;
            });
            const selected = participants.filter(function(checkbox) {
                return checkbox.checked;
            });
            summary.textContent = selected.length ? selected.length + ' participant' + (selected.length > 1 ? 's' : '') + ' selected' : 'Choose your option';
            participantTrigger.classList.toggle('is-placeholder', selected.length === 0);
        }

        function updateEmployee() {
            division.value = employee.selectedOptions[0]?.dataset.division || '';
            updateParticipants();
        }

        employee.addEventListener('change', updateEmployee);
        participants.forEach(function(checkbox) {
            checkbox.addEventListener('change', updateParticipants);
        });
        search.addEventListener('input', function() {
            const query = this.value.trim().toLowerCase();
            let visible = 0;
            participantSelect.querySelectorAll('.participant-row').forEach(function(row) {
                row.hidden = !row.textContent.toLowerCase().includes(query);
                if (!row.hidden) visible++;
            });
            participantEmpty.hidden = visible !== 0;
        });
        search.addEventListener('keydown', function(event) {
            if (event.key === 'Enter') event.preventDefault();
        });

        projectOptions.forEach(function(option) {
            option.addEventListener('click', function() {
                projectInput.value = option.dataset.id;
                projectSummary.textContent = option.dataset.name;
                projectTrigger.classList.remove('is-placeholder');
                projectTrigger.style.borderColor = '';
                projectSelect.open = false;
            });
        });
        projectSearch.addEventListener('input', function() {
            const query = this.value.trim().toLowerCase();
            let visible = 0;
            projectOptions.forEach(function(option) {
                option.hidden = !option.dataset.name.toLowerCase().includes(query);
                if (!option.hidden) visible++;
            });
            projectEmpty.hidden = visible !== 0;
        });
        projectSearch.addEventListener('keydown', function(event) {
            if (event.key === 'Enter') event.preventDefault();
        });

        participantSelect.addEventListener('toggle', function() {
            if (this.open) {
                projectSelect.open = false;
                requestAnimationFrame(() => search.focus());
            } else {
                search.value = '';
                search.dispatchEvent(new Event('input'));
            }
        });

        projectSelect.addEventListener('toggle', function() {
            if (this.open) {
                participantSelect.open = false;
                requestAnimationFrame(() => projectSearch.focus());
            } else {
                projectSearch.value = '';
                projectSearch.dispatchEvent(new Event('input'));
            }
        });

        document.addEventListener('click', function(event) {
            if (participantSelect.open && !participantSelect.contains(event.target)) {
                participantSelect.open = false;
            }
            if (projectSelect.open && !projectSelect.contains(event.target)) {
                projectSelect.open = false;
            }
        });

        participantSelect.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && participantSelect.open) {
                event.preventDefault();
                participantSelect.open = false;
                participantTrigger.focus();
            }
        });
        projectSelect.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && projectSelect.open) {
                event.preventDefault();
                projectSelect.open = false;
                projectTrigger.focus();
            }
        });

        document.getElementById('assignmentForm').addEventListener('submit', function(event) {
            if (!projectInput.value) {
                event.preventDefault();
                projectSelect.open = true;
                projectSearch.focus();
                projectTrigger.style.borderColor = '#dc3545';
            }
        });

        // Align the fixed footer with the actual layout, including sidebar changes.
        const page = document.querySelector('.assignment-create');
        const main = page.closest('.main') || page.closest('main') || page;

        function updateFooter() {
            const rect = main.getBoundingClientRect();
            page.style.setProperty('--al-footer-left', Math.max(0, rect.left) + 'px');
            page.style.setProperty('--al-footer-right', Math.max(0, document.documentElement.clientWidth - rect.right) + 'px');
        }
        updateFooter();
        window.addEventListener('resize', updateFooter);
        if (window.ResizeObserver) {
            const observer = new ResizeObserver(updateFooter);
            observer.observe(main);
        }

        file.addEventListener('change', function() {
            const fileLabel = document.getElementById('itineraryName');
            fileLabel.textContent = this.files[0]?.name || fileLabel.dataset.placeholder;
        });
        updateEmployee();

        const existingPdfModal = document.getElementById('editItineraryModal');
        const existingPdfFrame = document.getElementById('editItineraryFrame');
        if (existingPdfModal && existingPdfFrame) {
            existingPdfModal.addEventListener('show.bs.modal', function() {
                existingPdfFrame.src = existingPdfFrame.dataset.src;
            });
            existingPdfModal.addEventListener('hidden.bs.modal', function() {
                existingPdfFrame.src = 'about:blank';
            });
        }

        if (window.jQuery && jQuery.fn.summernote) {
            jQuery('#assignmentDescription').summernote({
                placeholder: 'Input...',
                height: 89,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline']],
                    ['para', ['paragraph', 'ul', 'ol']],
                    ['view', ['undo', 'redo']]
                ]
            });
            jQuery('#assignmentDescription').next('.note-editor').find('.note-toolbar .note-view').addClass('note-view-actions');

            document.getElementById('assignmentForm').addEventListener('submit', function() {
                document.getElementById('assignmentDescription').value = jQuery('#assignmentDescription').summernote('code');
            });
        }
    });
</script>
<?= $this->endSection() ?>
