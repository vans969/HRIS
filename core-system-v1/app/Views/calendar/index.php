<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<style>
    .wrapper .main:has(.hr-calendar),
    .main>main:has(.hr-calendar) {
        background: #18191B !important;
        min-width: 0;
        flex-shrink: 1;
    }

    .main>main:has(.hr-calendar)>.container-fluid {
        width: 100%;
        max-width: 100%;
        min-width: 0;
    }

    .hr-calendar {
        color: #EDEEF0;
        min-width: 0;
        padding-bottom: 56px;
    }

    .hr-calendar .text-muted {
        color: #A9ADB7 !important;
    }

    .hr-calendar .cal-panel,
    .hr-calendar-modal .modal-content {
        background: #161717;
        border: 1px solid #292B30;
        border-radius: 8px;
        color: #EDEEF0;
        min-width: 0;
    }

    .hr-calendar .btn-primary,
    .hr-calendar-modal .btn-primary {
        background: #2C65EB;
        border-color: #2C65EB;
        color: #fff;
    }

    .hr-calendar .cal-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 6px;
    }

    .hr-calendar .cal-weekday {
        text-align: center;
        color: #A9ADB7;
        font-size: 11px;
        padding: 9px 0;
    }

    .hr-calendar .cal-day {
        min-width: 0;
        height: 66px;
        border: 1px solid transparent;
        border-radius: 4px;
        background: #1A1B1C;
        color: #A9ADB7;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 5px;
        font-size: 13px;
        cursor: pointer;
    }

    .hr-calendar .cal-day:hover {
        background: #25262A;
    }

    .hr-calendar .cal-day.outside {
        opacity: .55;
    }

    .hr-calendar .cal-day.selected {
        border-color: #8385F4;
        background: #23242B;
        color: #fff;
    }

    .hr-calendar .cal-day.today {
        font-weight: 600;
        color: #fff;
    }

    .hr-calendar .cal-dots {
        display: flex;
        gap: 4px;
        min-height: 6px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .hr-calendar .cal-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        display: inline-block;
        background: var(--event-color);
    }

    .hr-calendar .expected {
        --event-color: #FF646A;
        --event-bg: #302020;
    }

    .hr-calendar .actual {
        --event-color: #9BEF85;
        --event-bg: #233022;
    }

    .hr-calendar .assignment {
        --event-color: #82C9F4;
        --event-bg: #202C32;
    }

    .hr-calendar .hr {
        --event-color: #8385F4;
        --event-bg: #232333;
    }

    .hr-calendar .cal-event {
        border-left: 2px solid var(--event-color);
        background: var(--event-bg);
        border-radius: 4px;
        padding: 10px;
        margin-bottom: 9px;
        overflow-wrap: anywhere;
    }

    .hr-calendar .cal-event-title {
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 3px;
    }

    .hr-calendar .cal-event-notes {
        font-size: 11px;
        white-space: pre-wrap;
        line-height: 1.5;
    }

    .hr-calendar .cal-event-date {
        font-size: 10px;
        color: #A9ADB7;
        margin-top: 5px;
    }

    .hr-calendar .cal-legend {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
        font-size: 10px;
        color: #A9ADB7;
    }

    .hr-calendar .cal-legend .cal-dot {
        width: 8px;
        height: 8px;
        border-radius: 2px;
        margin-right: 4px;
    }

    .hr-calendar .cal-date-popover {
        position: fixed;
        z-index: 1040;
        width: 340px;
        max-width: calc(100vw - 24px);
        background: #161717;
        border: 1px solid #292B30;
        border-radius: 8px;
        padding: 14px;
        box-shadow: 0 8px 28px rgba(0, 0, 0, .45);
    }

    .hr-calendar .cal-date-popover[hidden] {
        display: none !important;
    }

    .hr-calendar .cal-popover-events {
        overflow-y: auto;
        overscroll-behavior: contain;
        min-height: 0;
    }

    .hr-calendar .cal-date-popover .cal-event:last-child {
        margin-bottom: 0;
    }

    .hr-calendar .cal-popover-close {
        background: transparent;
        color: #A9ADB7;
        border: 0;
        font-size: 22px;
        line-height: 1;
        padding: 0 4px;
    }

    .hr-calendar .cal-nav {
        background: none;
        border: 0;
        color: #A9ADB7;
        font-size: 24px;
        line-height: 1;
        padding: 0 5px;
    }

    .hr-calendar-modal .form-control {
        background: #161717;
        border: 1px solid #292B30;
        color: #EDEEF0;
        border-radius: 12px;
        min-height: 46px;
        color-scheme: dark;
        font-size: 14px;
    }

    .hr-calendar-modal .form-control::placeholder {
        color: #A9ADB7;
    }

    .hr-calendar-modal .form-label {
        font-size: 14px;
    }

    .hr-calendar-modal .note-editor.note-frame,
    .hr-calendar-modal .note-toolbar,
    .hr-calendar-modal .note-editable {
        background: #161717 !important;
        border-color: #292B30 !important;
    }

    .hr-calendar-modal .note-editor.note-frame {
        border-radius: 10px;
        overflow: hidden;
    }

    .hr-calendar-modal .note-toolbar {
        border-bottom: 0 !important;
    }

    .hr-calendar-modal .note-statusbar {
        display: none;
    }

    .hr-calendar-modal .modal-footer {
        border: 0;
    }

    @media(max-width:575px) {
        .hr-calendar .cal-day {
            height: 49px;
        }

        .hr-calendar .cal-grid {
            gap: 3px;
        }
    }
</style>
<div class="row g-0">
    <section class="col-12 hr-calendar">
        <header class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h4 fw-semibold mb-1">Calendar</h1>
                <p class="small text-muted mb-0">View HR events, hiring dates, and business trip departures</p>
            </div>
            <button type="button" class="btn btn-primary btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#hrCreateEvent">+ Create Event</button>
        </header>
        <div class="row g-3">
            <div class="col-12 col-lg-8">
                <section class="card cal-panel p-3 h-100">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <h2 class="h6 mb-0" id="hrMonthLabel"></h2><button type="button" class="cal-nav" id="hrPrev" aria-label="Previous month">‹</button><button type="button" class="cal-nav" id="hrNext" aria-label="Next month">›</button>
                    </div>
                    <div class="cal-grid" aria-hidden="true"><?php foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day): ?><div class="cal-weekday"><?= esc($day) ?></div><?php endforeach; ?></div>
                    <div class="cal-grid" id="hrDays"></div>
                    <div class="cal-legend mt-3"><span class="expected"><i class="cal-dot"></i>Expected Join</span><span class="actual"><i class="cal-dot"></i>Actual Join</span><span class="assignment"><i class="cal-dot"></i>Assignment Letter</span><span class="hr"><i class="cal-dot"></i>HR Event</span></div>
                </section>
            </div>
            <div class="col-12 col-lg-4">
                <section class="card cal-panel p-3 h-100">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                        <h2 class="h6 mb-0" id="hrEventHeading">Weekly Event</h2>
                    </div>
                    <div id="hrEvents" aria-live="polite"></div>
                </section>
            </div>
        </div>
        <div id="hrDatePopover" class="cal-date-popover" role="region" aria-labelledby="hrPopoverTitle" hidden>
            <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                <h2 id="hrPopoverTitle" class="h6 mb-0"></h2>
                <button type="button" id="hrPopoverClose" class="cal-popover-close" aria-label="Close date events">&times;</button>
            </div>
            <div id="hrPopoverEvents" class="cal-popover-events"></div>
        </div>
    </section>
</div>
<div class="modal fade hr-calendar-modal" id="hrCreateEvent" tabindex="-1" aria-labelledby="hrCreateTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" style="max-width:660px;">
        <form class="modal-content" id="hrEventForm" method="post" action="<?= esc($storeUrl ?? base_url('Calendar/store')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" id="hrEventId" name="event_id" value="">
            <div class="modal-body p-3 p-sm-4">
                <h2 class="h6 mb-1" id="hrCreateTitle">Create Event</h2>
                <p class="small mb-4" style="color:#A9ADB7;">Add an event to the HR calendar.</p>
                <div class="mb-3"><label class="form-label" for="hrEventDate">Date</label><input type="date" id="hrEventDate" name="event_date" class="form-control" required></div>
                <div class="mb-3"><label class="form-label" for="hrEventTitle">Event title</label><input type="text" id="hrEventTitle" name="title" class="form-control" placeholder="Input..." maxlength="200" required></div>
                <div><label class="form-label" for="hrEventNotes">Notes</label><textarea id="hrEventNotes" name="notes" class="form-control" rows="5" placeholder="Input..."></textarea></div>
            </div>
            <div class="modal-footer px-3 pb-3 pt-0"><button type="button" class="btn btn-sm text-secondary px-3" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary px-4 py-2">Submit</button></div>
        </form>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const source = <?= json_encode($events ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) ?>;
        const events = Array.isArray(source) ? source.slice() : [];
        const storeUrl = <?= json_encode($storeUrl ?? base_url('Calendar/store'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const updateUrl = <?= json_encode($updateUrl ?? base_url('Calendar/update'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const types = ['expected', 'actual', 'assignment', 'hr'];
        const now = new Date();
        const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        let selected = new Date(today),
            month = new Date(today.getFullYear(), today.getMonth(), 1),
            weekAnchor = new Date(today);
        let activeDay = null;
        const el = id => document.getElementById(id);
        const key = d => `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
        const parse = s => new Date(Number(s.slice(0, 4)), Number(s.slice(5, 7)) - 1, Number(s.slice(8, 10)));
        const format = d => d.toLocaleDateString('en-GB', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
        const make = (tag, cls, value) => {
            const node = document.createElement(tag);
            if (cls) node.className = cls;
            if (value !== undefined) node.textContent = value;
            return node;
        };
        const plain = value => {
            const doc = new DOMParser().parseFromString(String(value ?? ''), 'text/html');
            doc.querySelectorAll('script,style').forEach(n => n.remove());
            doc.querySelectorAll('br').forEach(n => n.replaceWith('\n'));
            doc.querySelectorAll('p,div,li').forEach(n => n.append('\n'));
            return doc.body.textContent.trim();
        };

        function renderDays() {
            el('hrMonthLabel').textContent = month.toLocaleDateString('en-GB', {
                month: 'long',
                year: 'numeric'
            });
            const grid = el('hrDays');
            grid.replaceChildren();
            const offset = (month.getDay() + 6) % 7;
            const total = new Date(month.getFullYear(), month.getMonth() + 1, 0).getDate();
            const count = Math.ceil((offset + total) / 7) * 7;
            for (let i = 0; i < count; i++) {
                const d = new Date(month.getFullYear(), month.getMonth(), i - offset + 1),
                    dateKey = key(d);
                const btn = make('button', 'cal-day' + (d.getMonth() !== month.getMonth() ? ' outside' : '') + (dateKey === key(selected) ? ' selected' : '') + (dateKey === key(today) ? ' today' : ''));
                btn.type = 'button';
                btn.setAttribute('aria-label', format(d));
                btn.setAttribute('aria-pressed', String(dateKey === key(selected)));
                btn.setAttribute('aria-controls', 'hrDatePopover');
                btn.setAttribute('aria-expanded', 'false');
                btn.append(make('span', '', d.getDate()));
                const dots = make('span', 'cal-dots');
                types.filter(t => events.some(e => e.date === dateKey && e.type === t)).forEach(t => dots.append(make('i', 'cal-dot ' + t)));
                btn.append(dots);
                btn.addEventListener('click', () => {
                    if (activeDay === btn && !el('hrDatePopover').hidden) {
                        closePopover();
                        return;
                    }
                    selected = d;
                    grid.querySelectorAll('.cal-day').forEach(day => {
                        day.classList.toggle('selected', day === btn);
                        day.setAttribute('aria-pressed', String(day === btn));
                    });
                    openPopover(btn, d);
                });
                grid.append(btn);
            }
        }

        function renderCards(panel, rows, emptyMessage) {
            panel.replaceChildren();
            if (!rows.length) {
                panel.append(make('p', 'small text-muted mb-0', emptyMessage));
                return;
            }
            rows.forEach(e => {
                const card = make('article', 'cal-event ' + (types.includes(e.type) ? e.type : 'hr'));
                card.append(make('div', 'cal-event-title', e.title), make('div', 'cal-event-notes', plain(e.notes)), make('div', 'cal-event-date', format(parse(e.date))));
                panel.append(card);
            });
        }

        function renderEvents() {
            const start = new Date(weekAnchor);
            start.setDate(start.getDate() - (start.getDay() + 6) % 7);
            const end = new Date(start);
            end.setDate(end.getDate() + 6);
            const rows = events.filter(e => e.date >= key(start) && e.date <= key(end)).sort((a, b) => a.date.localeCompare(b.date));
            renderCards(el('hrEvents'), rows, 'No events for this week.');
        }

        function closePopover(restoreFocus = false) {
            el('hrDatePopover').hidden = true;
            if (activeDay) {
                activeDay.setAttribute('aria-expanded', 'false');
                if (restoreFocus) activeDay.focus();
            }
            activeDay = null;
        }

        function positionPopover() {
            if (!activeDay || el('hrDatePopover').hidden) return;
            const pop = el('hrDatePopover'),
                body = el('hrPopoverEvents'),
                rect = activeDay.getBoundingClientRect();
            const margin = 12,
                gap = 8,
                vw = document.documentElement.clientWidth,
                vh = window.innerHeight;
            if (rect.bottom <= 0 || rect.top >= vh) {
                closePopover();
                return;
            }
            body.style.maxHeight = Math.max(40, Math.min(340, vh - 100)) + 'px';
            const w = pop.offsetWidth,
                h = pop.offsetHeight;
            let left = rect.left + (rect.width - w) / 2;
            left = Math.max(margin, Math.min(left, vw - w - margin));
            let top = rect.bottom + gap;
            if (top + h > vh - margin && rect.top - gap - h >= margin) top = rect.top - gap - h;
            top = Math.max(margin, Math.min(top, vh - h - margin));
            pop.style.left = left + 'px';
            pop.style.top = top + 'px';
        }

        function openPopover(btn, d) {
            closePopover();
            activeDay = btn;
            btn.setAttribute('aria-expanded', 'true');
            el('hrPopoverTitle').textContent = format(d);
            renderCards(el('hrPopoverEvents'), events.filter(e => e.date === key(d)), 'No events for this date.');
            el('hrDatePopover').hidden = false;
            positionPopover();
        }

        function render() {
            closePopover();
            renderDays();
            renderEvents();
        }

        function shift(n) {
            month = new Date(month.getFullYear(), month.getMonth() + n, 1);
            const isCurrentMonth =
                month.getFullYear() === today.getFullYear() &&
                month.getMonth() === today.getMonth();
            selected = new Date(isCurrentMonth ? today : month);
            weekAnchor = new Date(selected);
            render();
        }
        el('hrPrev').addEventListener('click', () => shift(-1));
        el('hrNext').addEventListener('click', () => shift(1));
        el('hrPopoverClose').addEventListener('click', () => closePopover(true));
        document.addEventListener('click', e => {
            if (activeDay && !activeDay.contains(e.target) && !el('hrDatePopover').contains(e.target)) closePopover();
        });
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && activeDay) closePopover(true);
        });
        window.addEventListener('resize', positionPopover);
        window.addEventListener('scroll', positionPopover, true);
        const modal = el('hrCreateEvent'),
            form = el('hrEventForm');
        modal.addEventListener('show.bs.modal', () => {
            closePopover();
            if (!el('hrEventId').value) {
                form.action = storeUrl;
                el('hrCreateTitle').textContent = 'Create Event';
                el('hrEventDate').value = key(selected);
            }
        });
        modal.addEventListener('shown.bs.modal', () => {
            if (window.jQuery && jQuery.fn.summernote && !jQuery('#hrEventNotes').next('.note-editor').length) {
                jQuery('#hrEventNotes').summernote({
                    placeholder: 'Input...',
                    height: 95,
                    toolbar: [
                        ['style', ['bold', 'italic', 'underline']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['view', ['undo', 'redo']]
                    ]
                });
            }
        });
        modal.addEventListener('hidden.bs.modal', () => {
            form.reset();
            form.action = storeUrl;
            el('hrEventId').value = '';
            el('hrCreateTitle').textContent = 'Create Event';
            if (window.jQuery && jQuery.fn.summernote && jQuery('#hrEventNotes').next('.note-editor').length) jQuery('#hrEventNotes').summernote('reset');
        });
        form.addEventListener('submit', () => {
            if (window.jQuery && jQuery.fn.summernote && jQuery('#hrEventNotes').next('.note-editor').length) {
                el('hrEventNotes').value = jQuery('#hrEventNotes').summernote('code');
            }
        });

        render();
    });
</script>
<?= $this->endSection() ?>
