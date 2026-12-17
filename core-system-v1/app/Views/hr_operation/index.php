<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<style>
    .wrapper .main:has(.manpower-page),
    .main>main:has(.manpower-page) {
        background: #18191B !important;
        min-width: 0;
        flex-shrink: 1;
    }

    .main>main:has(.manpower-page)>.container-fluid {
        width: 100%;
        max-width: 100%;
        min-width: 0;
    }

    .manpower-page {
        min-width: 0;
        max-width: 100%;
        color: #EDEEF0;
        padding-bottom: 56px;
    }

    .manpower-page .manpower-panel {
        min-width: 0;
        max-width: 100%;
    }

    .manpower-page .table-responsive {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
    }

    .manpower-page {
        color: #EDEEF0;
        padding-bottom: 56px;
    }

    .manpower-page .text-muted {
        color: #A9ADB7 !important;
    }

    .manpower-panel {
        background: #161717;
        color: inherit;
        border: 1px solid var(--Border, #292B30);
        border-radius: 8px;
        overflow: hidden;
    }

    .manpower-page .btn-primary {
        background: #2C65EB;
        border-color: #2C65EB;
    }

    .manpower-search {
        width: min(100%, 265px);
    }

    .manpower-search .form-control {
        padding-left: 29px;
        background: #161717;
        color: #EDEEF0;
        border-color: var(--Border, #292B30);
    }

    .manpower-search-icon {
        position: absolute;
        left: 10px;
        top: 50%;
        width: 13px;
        height: 13px;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .manpower-page .form-control::placeholder {
        color: #A9ADB7;
    }

    .manpower-page .manpower-table {
        --bs-table-border-color: var(--Border, #292B30);
        color: #EDEEF0;
        border-top: 1px solid var(--Border, #292B30);
    }

    .manpower-page .manpower-table>thead,
    .manpower-page .manpower-table>tbody {
        border-color: var(--Border, #292B30);
    }

    .manpower-page .manpower-table tr.manpower-request-row > td {
        background-color: inherit;
    }

    .manpower-page .manpower-table> :not(caption)>tr>* {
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

    .manpower-page .manpower-table>thead>tr>th {
        background-color: #202125;
        color: #A9ADB7;
        font-size: 11px;
        font-weight: 400;
    }

    .manpower-page .manpower-table> :not(caption)>tr> :last-child {
        border-right: 0;
    }

    .manpower-page .manpower-table> :not(:last-child)> :last-child>* {
        border-bottom-color: var(--Border, #292B30);
    }

    .manpower-page .manpower-table>tbody:last-child>tr:last-child>td {
        border-bottom: 0;
    }

    .manpower-time-note {
        font-size: 10px;
    }

    .manpower-badge {
        background: #FFFFFF08;
        color: #A9ADB7;
        white-space: normal;
    }

    .manpower-badge::before {
        content: '';
        display: inline-block;
        width: 5px;
        height: 5px;
        margin-right: 5px;
        border-radius: 50%;
        background: currentColor;
        vertical-align: middle;
    }

    .manpower-badge.success {
        background: #00B89C0D;
        color: #00B89C;
    }

    .manpower-badge.warning {
        background: #FF65000D;
        color: #FF750F;
    }

    .manpower-badge.danger {
        background: #FA176A0D;
        color: #FF3B83;
    }

    .manpower-badge.stage {
        background: #9257EF0D;
        color: #AE7AFB;
    }

    .manpower-history-toggle {
        cursor: pointer;
        list-style: none;
    }

    .manpower-history-toggle::-webkit-details-marker {
        display: none;
    }

    .manpower-chevron {
        width: 7px;
        height: 7px;
        border-right: 1px solid currentColor;
        border-bottom: 1px solid currentColor;
        transform: rotate(45deg);
    }

    details[open] .manpower-chevron {
        transform: rotate(225deg);
    }

    .manpower-page .manpower-table tbody tr.clickable-row {
        cursor: pointer;
    }

    .manpower-page .manpower-table tbody tr.clickable-row:hover>td {
        background-color: #2A2A30;
    }
</style>

<div class="row">
    <section class="manpower-page col-12">
        <header class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h4 fw-semibold mb-1">Manpower Request</h1>
                <p class="small text-muted mb-0">Submit and track approvals for staffing requests.</p>
            </div>
            <a href="<?= base_url('ManpowerRequest/createManpowerRequest') ?>"
                class="btn btn-primary btn-sm px-3 py-2"
                style="background-color: #2C65EB; border-color: #2C65EB; color: #FFFFFF;">
                <span aria-hidden="true">+</span> Create Manpower Request
            </a>
        </header>

        <section class="card manpower-panel mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 px-3 py-2">
                <h2 class="h6 mb-0">On Progress</h2>
                <div class="manpower-search position-relative">
                    <label for="manpower-search" class="visually-hidden">Search manpower requests</label>
                    <img src="<?= base_url('public/assets/icon/navbar/search.svg') ?>" class="manpower-search-icon" alt="">
                    <input id="manpower-search" type="search" class="form-control form-control-sm" placeholder="Search item name...">
                </div>
            </div>
            <div class="table-responsive w-100">
                <table class="table manpower-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Request ID</th>
                            <th scope="col">Job title</th>
                            <th scope="col">Requester</th>
                            <th scope="col">Created date</th>
                            <th scope="col">Expected join</th>
                            <th scope="col">Time Status</th>
                            <th scope="col">Stage</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody id="manpower-progress-rows">
                        <?php foreach ($requests as [$id, $jobTitle, $requester, $created, $join, $timeStatus, $timeNote, $stage, $status]): ?>
                            <?php $target_url = base_url('ManpowerRequest/detailRequest/' . rawurlencode($id)); ?>
                            <tr class="manpower-request-row" style="color:#fff; height:64px; cursor:pointer; background-color:#16171B;"
                                onmouseover="this.style.backgroundColor='#2A2A30';"
                                onmouseout="this.style.backgroundColor='#16171B';"
                                onclick="window.location=this.dataset.url"
                                data-url="<?= esc($target_url, 'attr') ?>">
                                <td><?= esc($id) ?></td>
                                <td><?= esc($jobTitle) ?></td>
                                <td><?= esc($requester) ?></td>
                                <td><?= esc($created) ?></td>
                                <td><?= esc($join) ?></td>
                                <td class="text-center">
                                    <span class="badge manpower-badge fw-normal <?= $timeStatus === 'On Track' ? 'success' : 'danger' ?>"><?= esc($timeStatus) ?></span>
                                    <small class="manpower-time-note d-block text-muted mt-1"><?= esc($timeNote) ?></small>
                                </td>
                                <td><span class="badge manpower-badge fw-normal <?= $stage === 'Approval MRF' ? '' : 'stage' ?>"><?= esc($stage) ?></span></td>
                                <td><span class="badge manpower-badge fw-normal <?= strpos($status, 'Approved') === 0 ? 'success' : 'warning' ?>"><?= esc($status) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tbody>
                        <tr id="manpower-no-results" <?= $requests ? 'hidden' : '' ?>>
                            <td colspan="8" class="text-center text-muted">No requests found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <details class="card manpower-panel">
            <summary class="manpower-history-toggle d-flex justify-content-between align-items-center px-3 py-3">
                <span class="h6 mb-0">History Manpower Request</span>
                <span class="manpower-chevron" aria-hidden="true"></span>
            </summary>
            <div class="table-responsive w-100">
                <table class="table manpower-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Request ID</th>
                            <th scope="col">Job title</th>
                            <th scope="col">Expected join</th>
                            <th scope="col">Requester</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as [$id, $jobTitle, $join, $requester, $status]): ?>
                            <?php $target_url = base_url('ManpowerRequest/detailRequest/' . rawurlencode($id)); ?>
                            <tr class="manpower-request-row" style="color:#fff; height:64px; cursor:pointer; background-color:#16171B;"
                                onmouseover="this.style.backgroundColor='#2A2A30';"
                                onmouseout="this.style.backgroundColor='#16171B';"
                                onclick="window.location=this.dataset.url"
                                data-url="<?= esc($target_url, 'attr') ?>">
                                <td><?= esc($id) ?></td>
                                <td><?= esc($jobTitle) ?></td>
                                <td><?= esc($join) ?></td>
                                <td><?= esc($requester) ?></td>
                                <td><span class="badge manpower-badge fw-normal <?= strpos($status, 'Approved') === 0 ? 'success' : 'warning' ?>"><?= esc($status) ?></span></td>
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
    const manpowerSearch = document.getElementById('manpower-search');
    const manpowerRows = document.querySelectorAll('#manpower-progress-rows tr');
    const manpowerNoResults = document.getElementById('manpower-no-results');

    manpowerSearch.addEventListener('input', function() {
        const search = this.value.trim().toLowerCase();
        let hasResults = false;

        manpowerRows.forEach(function(row) {
            const matches = row.textContent.toLowerCase().includes(search);
            row.hidden = !matches;
            hasResults = hasResults || matches;
        });

        manpowerNoResults.hidden = hasResults;
    });
</script>

<?= $this->endSection() ?>
