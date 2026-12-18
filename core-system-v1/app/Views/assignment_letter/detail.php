<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<style>
    .main:has(.assignment-detail),
    .main>main:has(.assignment-detail) {
        background: #18191B !important;
    }

    .main>main:has(.assignment-detail)>.container-fluid {
        min-width: 0;
    }

    .assignment-detail {
        color: #EDEEF0;
        padding-bottom: 64px;
    }

    .assignment-detail .text-muted {
        color: #A9ADB7 !important;
    }

    .assignment-detail .back-link {
        color: #EDEEF0;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
    }

    .assignment-detail .back-link:hover {
        color: #fff;
    }

    .assignment-detail h1 {
        font-size: 22px;
        font-weight: 600;
    }

    .assignment-detail h2 {
        font-size: 16px;
        font-weight: 500;
    }

    .assignment-detail .assignment-card {
        background: #161717;
        border: 1px solid #292B30;
        border-radius: 9px;
    }

    .assignment-detail .assignment-field {
        background: #202125;
        border-radius: 13px;
        min-height: 61px;
        padding: 11px 10px;
        margin: 0;
    }

    .assignment-detail .assignment-field dt {
        color: #A9ADB7;
        font-size: 12px;
        font-weight: 400;
        margin-bottom: 4px;
    }

    .assignment-detail .assignment-field dd {
        font-size: 14px;
        font-weight: 500;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .assignment-detail .assignment-field ol {
        padding-left: 20px;
        margin: 0;
    }

    .assignment-detail .section-divider {
        border: 0;
        border-top: 1px solid #292B30;
        opacity: 1;
        margin: 16px 0 20px;
    }

    .assignment-detail .btn {
        font-size: 12px;
        border-radius: 5px;
        padding: 8px 13px;
    }

    .assignment-detail .btn-outline-secondary {
        color: #EDEEF0;
        border-color: #292B30;
    }

    .assignment-detail .btn-outline-secondary:hover {
        background: #202125;
        border-color: #383B40;
    }

    .assignment-detail .btn-primary {
        color: #fff;
        background: #2C65EB;
        border-color: #2C65EB;
    }

    .assignment-detail .pdf-file {
        background: #202125;
        border-radius: 13px;
        min-height: 48px;
        font-size: 14px;
        font-weight: 500;
    }

    .assignment-detail .pdf-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        border-radius: 9px;
        background: #E913631A;
        color: #E91363;
    }

    .assignment-detail .milestone-list {
        list-style: none;
        padding: 0 0 0 18px;
        margin: 0;
    }

    .assignment-detail .milestone-list li {
        position: relative;
        padding-bottom: 18px;
        font-size: 14px;
        color: #A9ADB7;
    }

    .assignment-detail .milestone-list li:last-child {
        padding-bottom: 0;
    }

    .assignment-detail .milestone-list li::before {
        content: '';
        position: absolute;
        left: -18px;
        top: 5px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #292B30;
    }

    .assignment-detail .milestone-list li.completed {
        color: #EDEEF0;
    }

    .assignment-detail .milestone-list li.completed::before {
        background: #2C65EB;
    }

    .assignment-detail .milestone-list li:not(:last-child)::after {
        content: '';
        position: absolute;
        left: -14px;
        top: 17px;
        bottom: 0;
        border-left: 1px dashed #292B30;
    }

    .assignment-detail .milestone-list small {
        display: block;
        color: #A9ADB7;
        font-size: 11px;
        margin-top: 5px;
    }

    .assignment-detail .milestone-date {
        position: relative;
        height: 16px;
        margin-top: 5px;
        overflow: hidden;
        cursor: default;
    }

    .assignment-detail .milestone-date span {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        white-space: nowrap;
        transition: opacity .25s ease;
    }

    .assignment-detail .milestone-date .hovered,
    .assignment-detail .milestone-date:hover .normal {
        opacity: 0;
    }

    .assignment-detail .milestone-date:hover .hovered {
        opacity: 1;
    }


    /* Itinerary PDF preview (only on this detail page). */
    .assignment-detail .pdf-file:hover,
    .assignment-detail .pdf-file:focus-visible {
        background: #292B30;
    }

    #itineraryPdfModal .modal-content {
        background: #161717;
        color: #EDEEF0;
        border: 1px solid #292B30;
        border-radius: 10px;
        overflow: hidden;
        height: 88vh;
        height: 88dvh;
    }

    #itineraryPdfModal .modal-header {
        border-bottom: 1px solid #292B30;
        padding: 12px 16px;
        gap: 12px;
        flex-shrink: 0;
    }

    #itineraryPdfModal .modal-title {
        font-size: 14px;
        font-weight: 500;
        color: #EDEEF0;
        overflow-wrap: anywhere;
        min-width: 0;
    }

    #itineraryPdfModal .pdf-modal-actions {
        flex-shrink: 0;
    }

    #itineraryPdfModal .btn-primary {
        background: #2C65EB;
        border-color: #2C65EB;
        color: #fff;
        font-size: 12px;
        border-radius: 6px;
        padding: 8px 14px;
    }

    #itineraryPdfModal .btn-primary:hover {
        background: #2459D1;
        border-color: #2459D1;
    }

    #itineraryPdfModal .btn-close {
        opacity: .85;
    }

    #itineraryPdfModal .modal-body {
        display: flex;
        flex: 1 1 auto;
        min-height: 0;
        padding: 0;
        overflow: hidden;
        background: #202125;
    }

    #itineraryPdfModal iframe {
        display: block;
        flex: 1 1 auto;
        width: 100%;
        height: 100%;
        min-height: 0;
        border: 0;
    }

    @media (max-width: 575.98px) {
        #itineraryPdfModal .modal-content {
            height: 100vh;
            height: 100dvh;
            border-radius: 0;
        }

        #itineraryPdfModal .modal-header {
            padding: 10px 12px;
        }
    }

    .assignment-detail .milestone-list li.rejected {
        color: #FA176A;
    }

    .assignment-detail .milestone-list li.rejected::before {
        background: #FA176A;
    }

    .assignment-detail .milestone-card {
        height: 280px;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .assignment-detail .milestone-card h2 {
        flex-shrink: 0;
    }

    .assignment-detail .milestone-card .milestone-list {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        overflow-x: hidden;
        padding-right: 10px;
        scrollbar-width: thin;
        scrollbar-color: #393B42 transparent;
    }

    .assignment-detail .milestone-list::-webkit-scrollbar {
        width: 5px;
    }

    .assignment-detail .milestone-list::-webkit-scrollbar-thumb {
        background: #393B42;
        border-radius: 10px;
    }

    .assignment-detail .milestone-list::-webkit-scrollbar-track {
        background: transparent;
    }
</style>

<section class="assignment-detail">
    <a href="<?= base_url('AssignmentLetter') ?>" class="back-link d-inline-flex align-items-center gap-2 mb-4"><span aria-hidden="true">&lsaquo;</span> Back</a>

    <header class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="mb-0"><?= esc($assignment['purpose']) ?></h1>
            <p class="small text-muted mb-0">Submitted by <?= esc($assignment['requester']) ?> at <?= esc($assignment['created']) ?></p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <?php if ($assignment['status_code'] === 2): ?>
                <a href="<?= base_url('AssignmentLetter/exportPdf/' . (int) $assignment['id']) ?>"
                    target="_blank" rel="noopener" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
                    <svg width="16" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path d="M6 2h8l5 5v14a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1Z"/>
                        <path d="M14 2v5h5M8 12h8M8 16h8"/>
                    </svg> Export PDF
                </a>
            <?php endif; ?>
            <?php if (!empty($canEditAssignment)): ?>
                <a href="<?= base_url('AssignmentLetter/editAssignment/' . (int) $assignment['id']) ?>" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <path d="M12 5H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-7" />
                        <path d="m16 3 5 5-9 9-5 1 1-5 9-9Z" />
                    </svg>
                    Edit
                </a>
            <?php endif; ?>
            <?php if (($assignment['status_code'] === 0 && $assignment['can_hod_action']) || ($assignment['status_code'] === 1 && $assignment['can_hr_action'])): ?>
                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#rejectAssignmentModal">Reject</button>
                <form method="post" action="<?= base_url('AssignmentLetter/processApproval') ?>" class="assignment-approval-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_assignment" value="<?= (int) $assignment['id'] ?>">
                    <input type="hidden" name="action" value="<?= $assignment['status_code'] === 0 ? 'approve' : 'acknowledge' ?>">
                    <button type="submit" class="btn btn-primary assignment-confirm-action"
                        data-title="<?= $assignment['status_code'] === 0 ? 'Approve Assignment Letter' : 'Acknowledge Assignment Letter' ?>"
                        data-message="<?= $assignment['status_code'] === 0 ? 'You are about to approve this Assignment Letter.' : 'You are about to acknowledge this Assignment Letter.' ?>">
                        <?= $assignment['status_code'] === 0 ? 'Approve' : 'Acknowledge' ?>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </header>

    <div class="row g-3 align-items-start">
        <div class="col-12 col-lg-8">
            <section class="assignment-card p-3 mb-4">
                <h2 class="mb-3">Applicant Details</h2>
                <div class="row g-2">
                    <?php foreach ($assignment['applicants'] as $applicant): ?>
                        <div class="col-12 col-sm-6">
                            <dl class="assignment-field">
                                <dt>Employee</dt>
                                <dd><?= esc($applicant['employee']) ?></dd>
                            </dl>
                        </div>
                        <div class="col-12 col-sm-6">
                            <dl class="assignment-field">
                                <dt>Division</dt>
                                <dd><?= esc($applicant['division']) ?></dd>
                            </dl>
                        </div>
                    <?php endforeach; ?>
                </div>

                <hr class="section-divider">
                <h2 class="mb-3">Assignment Details</h2>
                <div class="row g-2">
                    <div class="col-12">
                        <dl class="assignment-field">
                            <dt>Project Name</dt>
                            <dd><?= esc($assignment['project_name']) ?></dd>
                        </dl>
                    </div>
                    <div class="col-12 col-sm-6">
                        <dl class="assignment-field">
                            <dt>Departure Date</dt>
                            <dd><?= esc($assignment['departure_date'] ?: 'dd/mm/yyyy') ?></dd>
                        </dl>
                    </div>
                    <div class="col-12 col-sm-6">
                        <dl class="assignment-field">
                            <dt>Return Date</dt>
                            <dd><?= esc($assignment['return_date'] ?: 'dd/mm/yyyy') ?></dd>
                        </dl>
                    </div>
                    <div class="col-12 col-sm-6">
                        <dl class="assignment-field">
                            <dt>Duration</dt>
                            <dd><?= esc($assignment['duration']) ?></dd>
                        </dl>
                    </div>
                    <div class="col-12 col-sm-6">
                        <dl class="assignment-field">
                            <dt>Transportation Mode</dt>
                            <dd><?= esc($assignment['transportation_mode']) ?></dd>
                        </dl>
                    </div>
                    <div class="col-12">
                        <dl class="assignment-field">
                            <dt>Task Description</dt>
                            <dd>
                                <ol><?php foreach ($assignment['task_description'] as $task): ?><li><?= esc($task) ?></li><?php endforeach; ?></ol>
                            </dd>
                        </dl>
                    </div>
                </div>
            </section>

            <section class="assignment-card p-3">
                <h2 class="mb-3">Itinerary</h2>
                <button type="button"
                    class="pdf-file d-flex align-items-center gap-2 px-2 py-1 text-decoration-none text-reset w-100 border-0 text-start"
                    data-bs-toggle="modal"
                    data-bs-target="#itineraryPdfModal">
                    <span class="pdf-icon" aria-hidden="true"><svg width="19" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M5 2h9l5 5v14a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1Z" />
                            <path d="M14 2v5h5M7 12h9M7 16h9M7 19h6" />
                        </svg></span>
                    <span><?= esc($assignment['itinerary']) ?></span>
                </button>
            </section>
        </div>

        <div class="col-12 col-lg-4">
            <aside class="assignment-card milestone-card p-3">
                <h2 class="mb-3">Milestone</h2>
                <ol class="milestone-list">

                    <?php
                    $milestones = $assignment['milestones'];

                    // Pisahkan milestone yang belum selesai dan sudah selesai.
                    $pending = array_filter($milestones, function ($item) {
                        return empty($item['completed']);
                    });

                    $completed = array_filter($milestones, function ($item) {
                        return !empty($item['completed']);
                    });

                    $milestones = array_merge($pending, $completed);
                    ?>

                    <?php foreach ($milestones as $milestone): ?>

                        <?php
                        $isRejected = $milestone['title'] === 'Rejected';

                        $milestoneClass = $isRejected
                            ? 'rejected'
                            : ($milestone['completed'] ? 'completed' : '');
                        ?>

                        <li class="<?= $milestoneClass ?>">

                            <?= esc($milestone['title']) ?>

                            <?php if ($milestone['completed']): ?>

                                <small class="milestone-date">
                                    <span class="normal">
                                        <?= esc($milestone['date'] ?? '-') ?>
                                    </span>

                                    <span class="hovered">
                                        <?= esc($milestone['actor']) ?>,
                                        <?= esc($milestone['date'] ?? '-') ?>
                                    </span>
                                </small>

                                <?php if ($isRejected && !empty($milestone['note'])): ?>
                                    <small><?= esc($milestone['note']) ?></small>
                                <?php endif; ?>

                            <?php endif; ?>

                        </li>

                    <?php endforeach; ?>

                </ol>
            </aside>
        </div>
    </div>
</section>

<div class="modal fade" id="rejectAssignmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:#161616;border:1px solid #DEE6ED1A;padding:18px;color:#fff;">
            <div class="modal-header border-0 p-0">
                <div>
                    <h5 class="modal-title" style="font-size:14px;">Reject Assignment Letter</h5>
                    <p class="m-0" style="font-size:12px;color:#808692;">Fill out this form to process</p>
                </div>
            </div>
            <form method="post" action="<?= base_url('AssignmentLetter/processApproval') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="id_assignment" value="<?= (int) $assignment['id'] ?>">
                <input type="hidden" name="action" value="reject">
                <div class="modal-body p-0 mt-3">
                    <label for="assignmentRejectNote" class="form-label">Reason Reject</label>
                    <textarea id="assignmentRejectNote" name="rejected_note" class="form-control" required maxlength="255" rows="3" style="background:#101015;color:#fff;border:1px solid #292B30;"></textarea>
                </div>
                <div class="modal-footer border-0 px-0 pb-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Itinerary PDF Preview -->
<div class="modal fade" id="itineraryPdfModal" tabindex="-1" aria-labelledby="itineraryPdfTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-fullscreen-sm-down">
        <div class="modal-content">
            <div class="modal-header justify-content-between">
                <h5 class="modal-title mb-0" id="itineraryPdfTitle"><?= esc($assignment['itinerary']) ?></h5>
                <div class="pdf-modal-actions d-flex align-items-center gap-3">
                    <a href="<?= esc($assignment['itinerary_url'], 'attr') ?>"
                        class="btn btn-primary"
                        download="<?= esc($assignment['itinerary'], 'attr') ?>">
                        Download
                    </a>
                    <button type="button" class="btn-close btn-close-white m-0"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body">
                <iframe id="itineraryPdfFrame"
                    title="Itinerary PDF preview"
                    src="about:blank"
                    data-src="<?= esc($assignment['itinerary_preview_url'], 'attr') ?>">
                </iframe>
            </div>
        </div>
    </div>
</div>

<script>
    (function() {
        const modal = document.getElementById('itineraryPdfModal');
        const frame = document.getElementById('itineraryPdfFrame');

        if (!modal || !frame) return;

        // Load only when the Bootstrap modal is opened.
        modal.addEventListener('show.bs.modal', function() {
            frame.src = frame.dataset.src;
        });

        // Unload after closing to release the PDF viewer.
        modal.addEventListener('hidden.bs.modal', function() {
            frame.src = 'about:blank';
        });
    })();
</script>

<?= $this->endSection() ?>
