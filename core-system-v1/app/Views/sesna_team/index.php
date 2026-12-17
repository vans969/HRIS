<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<style>
    .wrapper .main:has(.team-page),
    .main>main:has(.team-page) {
        background: #18191B !important;
        min-width: 0;
        flex-shrink: 1;
    }

    .main>main:has(.team-page)>.container-fluid {
        width: 100%;
        max-width: 100%;
        min-width: 0;
    }

    .team-page {
        min-width: 0;
        max-width: 100%;
        color: #EDEEF0;
        padding-bottom: 56px;
    }

    .team-page .team-panel {
        min-width: 0;
        max-width: 100%;
    }

    .team-page .table-responsive {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
    }

    .team-page {
        color: #EDEEF0;
        padding-bottom: 56px;
    }

    .team-page .text-muted {
        color: #A9ADB7 !important;
    }

    .team-panel {
        background: #161717;
        color: inherit;
        border: 1px solid var(--Border, #292B30);
        border-radius: 8px;
        overflow: hidden;
    }

    .team-page .btn-primary {
        background: #2C65EB;
        border-color: #2C65EB;
    }

    .team-search {
        width: min(100%, 265px);
    }

    .team-search .form-control {
        padding-left: 29px;
        background: #161717;
        color: #EDEEF0;
        border-color: var(--Border, #292B30);
    }

    .team-search-icon {
        position: absolute;
        left: 10px;
        top: 50%;
        width: 13px;
        height: 13px;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .team-page .form-control::placeholder {
        color: #A9ADB7;
    }

    .team-page .team-table {
        --bs-table-border-color: var(--Border, #292B30);
        color: #EDEEF0;
        border-top: 1px solid var(--Border, #292B30);
    }

    .team-page .team-table>thead,
    .team-page .team-table>tbody {
        border-color: var(--Border, #292B30);
    }


    .team-page .team-table> :not(caption)>tr>* {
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

    .team-page .team-table>thead>tr>th {
        background-color: #202125;
        color: #A9ADB7;
        font-size: 11px;
        font-weight: 400;
    }

    .team-page .team-table> :not(caption)>tr> :last-child {
        border-right: 0;
    }

    .team-page .team-table> :not(:last-child)> :last-child>* {
        border-bottom-color: var(--Border, #292B30);
    }

    .team-page .team-table>tbody:last-child>tr:last-child>td {
        border-bottom: 0;
    }

    .team-page .team-table tbody tr.team-row {
        cursor: pointer;
        height: 64px;
    }

    .team-page .team-table tbody tr.team-row:hover>td,
    .team-page .team-table tbody tr.team-row:focus-visible>td {
        background-color: #2A2A30;
    }

    .team-page .team-table tbody tr[hidden] {
        display: none !important;
    }

    .team-pagination {
        border-top: 1px solid var(--Border, #292B30);
        padding: 16px;
    }

    .team-pagination .pagination {
        gap: 6px;
        flex-wrap: wrap;
    }

    .team-pagination .page-link {
        background: transparent;
        border: 1px solid transparent;
        color: #EDEEF0;
        border-radius: 7px !important;
        min-width: 36px;
        text-align: center;
        font-size: 13px;
        padding: 9px 12px;
        box-shadow: none;
    }

    .team-pagination .page-item.active .page-link {
        background: #202125;
        border-color: #45454B;
        color: #fff;
    }

    .team-pagination .page-item.disabled .page-link {
        color: #858585;
        background: transparent;
    }

    .team-pagination .page-link:hover:not(:disabled) {
        background: #2A2A30;
    }
</style>
<div class="row">
    <section class="team-page col-12">
        <header class="mb-4">
            <h1 class="h4 fw-semibold mb-1">Sesna Team</h1>
            <p class="small text-muted mb-0">Employee records used to fill forms and select participants.</p>
        </header>
        <section class="card team-panel">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 px-3 py-2">
                <h2 class="h6 mb-0">List Team</h2>
                <div class="team-search position-relative">
                    <label for="team-search" class="visually-hidden">Search name</label>
                    <img src="<?= base_url('public/assets/icon/navbar/search.svg') ?>" class="team-search-icon" alt="">
                    <input id="team-search" type="search" class="form-control form-control-sm" placeholder="Search name...">
                </div>
            </div>
            <div class="table-responsive w-100">
                <table class="table team-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Employee ID</th>
                            <th scope="col">Department</th>
                            <th scope="col">Division</th>
                            <th scope="col">Job title</th>
                            <th scope="col">Join date</th>
                        </tr>
                    </thead>
                    <tbody id="team-rows">
                        <?php foreach ($teams as [$name, $employeeId, $department, $division, $jobTitle, $joinDate]): ?>
                            <?php $target_url = base_url('SesnaTeam/detailTeam/' . rawurlencode($employeeId)); ?>
                            <tr class="team-row" data-name="<?= esc($name, 'attr') ?>" data-url="<?= esc($target_url, 'attr') ?>"
                                tabindex="0" onclick="window.location.href=this.dataset.url"
                                onkeydown="if(event.key==='Enter' || event.key===' '){event.preventDefault();window.location.href=this.dataset.url;}">
                                <td><?= esc($name) ?></td>
                                <td><?= esc($employeeId) ?></td>
                                <td><?= esc($department) ?></td>
                                <td><?= esc($division) ?></td>
                                <td><?= esc($jobTitle) ?></td>
                                <td><?= esc($joinDate) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr id="team-empty" <?= !empty($teams) ? 'hidden' : '' ?>>
                            <td colspan="6" class="text-center text-muted">No team members found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <nav class="team-pagination" aria-label="Team pagination">
                <ul id="team-pagination" class="pagination justify-content-center mb-0"></ul>
            </nav>
        </section>
    </section>
</div>
<script>
    (() => {
        const search = document.getElementById('team-search');
        const rows = Array.from(document.querySelectorAll('#team-rows .team-row'));
        const empty = document.getElementById('team-empty');
        const pagination = document.getElementById('team-pagination');
        const pageSize = 5;
        let page = 1;

        function button(label, target, disabled = false, active = false) {
            const li = document.createElement('li');
            li.className = 'page-item' + (disabled ? ' disabled' : '') + (active ? ' active' : '');
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'page-link';
            btn.textContent = label;
            btn.disabled = disabled;
            if (active) btn.setAttribute('aria-current', 'page');
            btn.addEventListener('click', () => {
                page = target;
                render();
            });
            li.appendChild(btn);
            pagination.appendChild(li);
        }

        function render() {
            const query = search.value.trim().toLowerCase();
            const filtered = rows.filter(row => row.dataset.name.toLowerCase().includes(query));
            const pages = Math.max(1, Math.ceil(filtered.length / pageSize));
            page = Math.max(1, Math.min(page, pages));
            rows.forEach(row => row.hidden = true);
            filtered.slice((page - 1) * pageSize, page * pageSize).forEach(row => row.hidden = false);
            empty.hidden = filtered.length !== 0;
            pagination.replaceChildren();
            button('Previous', page - 1, page === 1);
            const shown = new Set([1, pages]);
            for (let i = Math.max(1, Math.min(page - 2, pages - 4)); i <= Math.min(pages, Math.max(5, page + 2)); i++) shown.add(i);
            let last = 0;
            [...shown].sort((a, b) => a - b).forEach(n => {
                if (n - last > 1) button('...', page, true);
                button(String(n), n, false, n === page);
                last = n;
            });
            button('Next', page + 1, page === pages);
        }
        search.addEventListener('input', () => {
            page = 1;
            render();
        });
        render();
    })();
</script>
<?= $this->endSection() ?>