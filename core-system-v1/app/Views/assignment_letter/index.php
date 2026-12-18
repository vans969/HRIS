<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<style>
    .wrapper .main:has(.assignment-page),
    .main>main:has(.assignment-page) {
        background: #18191B !important;
        min-width: 0;
        flex-shrink: 1;
    }

    .main>main:has(.assignment-page)>.container-fluid {
        width: 100%;
        max-width: 100%;
        min-width: 0;
    }

    .assignment-page {
        min-width: 0;
        max-width: 100%;
        color: #EDEEF0;
        padding-bottom: 56px;
    }

    .assignment-page .assignment-panel {
        min-width: 0;
        max-width: 100%;
    }

    .assignment-page .table-responsive {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
    }

    .assignment-page .text-muted {
        color: #A9ADB7 !important;
    }

    .assignment-panel {
        background: #161717;
        color: inherit;
        border: 1px solid var(--Border, #292B30);
        border-radius: 8px;
        overflow: hidden;
    }

    .assignment-page .btn-primary {
        background: #2C65EB;
        border-color: #2C65EB;
    }

    .assignment-search {
        width: min(100%, 265px);
    }

    .assignment-search .form-control {
        padding-left: 29px;
        background: #161717;
        color: #EDEEF0;
        border-color: var(--Border, #292B30);
    }

    .assignment-search-icon {
        position: absolute;
        left: 10px;
        top: 50%;
        width: 13px;
        height: 13px;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .assignment-page .form-control::placeholder {
        color: #A9ADB7;
    }

    .assignment-page .assignment-table {
        --bs-table-border-color: var(--Border, #292B30);
        color: #EDEEF0;
        border-top: 1px solid var(--Border, #292B30);
    }

    .assignment-page .assignment-table>thead,
    .assignment-page .assignment-table>tbody {
        border-color: var(--Border, #292B30);
    }

    .assignment-page .assignment-table> :not(caption)>tr>* {
        padding: 11px 14px;
        background-color: #161717;
        color: #EDEEF0;
        border: 0;
        border-right: 1px solid var(--Border, #292B30);
        border-bottom: 1px solid var(--Border, #292B30);
        box-shadow: none;
        font-size: 13px;
        overflow-wrap: break-word;
    }

    .assignment-page .assignment-table>thead>tr>th {
        background-color: #202125;
        color: #A9ADB7;
        font-size: 11px;
        font-weight: 400;
    }

    .assignment-page .assignment-table> :not(caption)>tr> :last-child {
        border-right: 0;
    }

    .assignment-page .assignment-table> :not(:last-child)> :last-child>* {
        border-bottom-color: var(--Border, #292B30);
    }

    .assignment-page .assignment-table>tbody:last-child>tr:last-child>td {
        border-bottom: 0;
    }

    .assignment-badge {
        background: #FFFFFF08;
        color: #A9ADB7;
        white-space: normal;
    }

    .assignment-badge::before {
        content: '';
        display: inline-block;
        width: 5px;
        height: 5px;
        margin-right: 5px;
        border-radius: 50%;
        background: currentColor;
        vertical-align: middle;
    }

    .assignment-badge.success {
        background: #00B89C0D;
        color: #00B89C;
    }

    .assignment-badge.warning {
        background: #FF65000D;
        color: #FF750F;
    }

    .assignment-badge.danger {
        background: #FA176A0D;
        color: #FF3B83;
    }

    .assignment-history-toggle {
        cursor: pointer;
        list-style: none;
    }

    .assignment-history-toggle::-webkit-details-marker {
        display: none;
    }

    .assignment-chevron {
        width: 7px;
        height: 7px;
        border-right: 1px solid currentColor;
        border-bottom: 1px solid currentColor;
        transform: rotate(45deg);
    }

    details[open] .assignment-chevron {
        transform: rotate(225deg);
    }

    .assignment-page .assignment-table tbody tr.clickable-row {
        cursor: pointer;
    }

    .assignment-page .assignment-table tbody tr.clickable-row:hover>td,
    .assignment-page .assignment-table tbody tr.clickable-row:focus>td {
        background-color: #2A2A30;
    }
</style>

<?php
$statusClass = static function (string $status): string {
    if (strpos($status, 'Rejected') === 0) {
        return 'danger';
    }
    if (strpos($status, 'Acknowledged') === 0 || strpos($status, 'Approved') === 0) {
        return 'success';
    }
    return 'warning';
};
?>


<div class="row g-0">
    <section class="assignment-page col-12">
        <header class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h4 fw-semibold mb-1">Assignment Letter</h1>
                <p class="small text-muted mb-0">Track business travel requests, approvals, and issued letters.</p>
            </div>
            <a href="<?= base_url('AssignmentLetter/createAssignment') ?>"
                class="btn btn-primary btn-sm px-3 py-2"
                style="background-color: #2C65EB; border-color: #2C65EB; color: #FFFFFF;">
                <span aria-hidden="true">+</span> Create Assignment Letter
            </a>
        </header>

        <section class="card assignment-panel mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 px-3 py-2">
                <h2 class="h6 mb-0">On Progress</h2>
                <div class="assignment-search position-relative">
                    <label for="assignment-search" class="visually-hidden">Search assignment letters</label>
                    <img src="<?= base_url('public/assets/icon/navbar/search.svg') ?>" class="assignment-search-icon" alt="">
                    <input id="assignment-search" type="search" class="form-control form-control-sm" placeholder="Search item name...">
                </div>
            </div>
            <div class="table-responsive w-100">
                <table class="table assignment-table align-middle mb-0 w-100">
                    <thead>
                        <tr>
                            <th scope="col">Request ID</th>
                            <th scope="col">Purpose</th>
                            <th scope="col">Created Date</th>
                            <th scope="col">Requester</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody id="assignment-progress-rows">
                        <?php foreach ($requests as [$requestNumber, $purpose, $created, $requester, $status, $id]): ?>
                            <?php $target_url = base_url('AssignmentLetter/detail?id=' . rawurlencode($id)); ?>
                            <tr class="clickable-row" tabindex="0" data-url="<?= esc($target_url, 'attr') ?>">
                                <td><?= esc($requestNumber) ?></td>
                                <td><?= esc($purpose) ?></td>
                                <td><?= esc($created) ?></td>
                                <td><?= esc($requester) ?></td>
                                <td><span class="badge assignment-badge fw-normal <?= $statusClass($status) ?>"><?= esc($status) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tbody>
                        <tr id="assignment-no-results" <?= $requests ? 'hidden' : '' ?>>
                            <td colspan="5" class="text-center text-muted">No requests found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <details class="card assignment-panel">
            <summary class="assignment-history-toggle d-flex justify-content-between align-items-center px-3 py-3">
                <span class="h6 mb-0">History Assignment Letter</span>
                <span class="assignment-chevron" aria-hidden="true"></span>
            </summary>
            <div class="table-responsive w-100">
                <table class="table assignment-table align-middle mb-0 w-100">
                    <thead>
                        <tr>
                            <th scope="col">Request ID</th>
                            <th scope="col">Purpose</th>
                            <th scope="col">Date</th>
                            <th scope="col">Requester</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as [$requestNumber, $purpose, $date, $requester, $status, $id]): ?>
                            <?php $target_url = base_url('AssignmentLetter/detail?id=' . rawurlencode($id)); ?>
                            <tr class="clickable-row" tabindex="0" data-url="<?= esc($target_url, 'attr') ?>">
                                <td><?= esc($requestNumber) ?></td>
                                <td><?= esc($purpose) ?></td>
                                <td><?= esc($date) ?></td>
                                <td><?= esc($requester) ?></td>
                                <td><span class="badge assignment-badge fw-normal <?= $statusClass($status) ?>"><?= esc($status) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$history): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">No request history.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </details>
    </section>

</div>

<script>
    const assignmentSearch = document.getElementById('assignment-search');
    const assignmentRows = document.querySelectorAll('#assignment-progress-rows tr');
    const assignmentNoResults = document.getElementById('assignment-no-results');

    assignmentSearch.addEventListener('input', function() {
        const search = this.value.trim().toLowerCase();
        let hasResults = false;

        assignmentRows.forEach(function(row) {
            const matches = row.textContent.toLowerCase().includes(search);
            row.hidden = !matches;
            hasResults = hasResults || matches;
        });

        assignmentNoResults.hidden = hasResults;
    });


    document.querySelectorAll('.clickable-row').forEach(function(row) {
        row.addEventListener('click', function() {
            window.location = this.dataset.url;
        });
        row.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                window.location = this.dataset.url;
            }
        });
    });
</script>

<?= $this->endSection() ?>
