<div class="row g-3">
    <div class="col-12 col-lg-8">
        <article class="card p-3">
            <h2>General Information</h2>
            <dl class="row g-2 mb-0">
                <div class="col-12 col-sm-6">
                    <div class="request-field h-100">
                        <dt>Company</dt>
                        <dd><?= esc($request_detail['company'] ?? '-') ?></dd>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="request-field h-100">
                        <dt>Work Location</dt>
                        <dd><?= esc($request_detail['work_location'] ?? '-') ?></dd>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="request-field h-100">
                        <dt>Job title</dt>
                        <dd><?= esc($request_detail['job_title'] ?? '-') ?></dd>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="request-field h-100">
                        <dt>Department</dt>
                        <dd><?= esc($request_detail['department'] ?? '-') ?></dd>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="request-field h-100">
                        <dt>Job Level</dt>
                        <dd><?= esc($request_detail['job_level'] ?? '-') ?></dd>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="request-field h-100">
                        <dt>Expected join</dt>
                        <dd><?= esc($request_detail['expected_join'] ?? '-') ?></dd>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="request-field h-100">
                        <dt>Reason for Request</dt>
                        <dd><?= esc($request_detail['reason'] ?? '-') ?></dd>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="request-field h-100">
                        <dt>Employee Being Replaced</dt>
                        <dd><?= esc($request_detail['replacement'] ?? '-') ?></dd>
                    </div>
                </div>
            </dl>
            <hr>
            <h2>Qualifications</h2>
            <dl class="row g-2 mb-0">
                <div class="col-12 col-sm-6">
                    <div class="request-field h-100">
                        <dt>Employment Status</dt>
                        <dd><?= esc($request_detail['employee_status'] ?? '-') ?></dd>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="request-field h-100">
                        <dt>Duration</dt>
                        <dd><?= esc($request_detail['duration'] ?? '-') ?></dd>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="request-field h-100">
                        <dt>Gender</dt>
                        <dd><?= esc($request_detail['gender'] ?? '-') ?></dd>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="request-field h-100">
                        <dt>Marital Status</dt>
                        <dd><?= esc($request_detail['marital_status'] ?? '-') ?></dd>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="request-field h-100">
                        <dt>Minimum Age</dt>
                        <dd><?= esc($request_detail['minimum_age'] ?? '-') ?></dd>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="request-field h-100">
                        <dt>Maximum Age</dt>
                        <dd><?= esc($request_detail['maximum_age'] ?? '-') ?></dd>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="request-field h-100">
                        <dt>Education</dt>
                        <dd><?= esc($request_detail['education'] ?? '-') ?></dd>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="request-field h-100">
                        <dt>Major</dt>
                        <dd><?= esc($request_detail['major'] ?? '-') ?></dd>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="request-field h-100">
                        <dt>Experience Area</dt>
                        <dd><?= esc($request_detail['experience_area'] ?? '-') ?></dd>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="request-field h-100">
                        <dt>Total Experience</dt>
                        <dd><?= esc($request_detail['total_experience'] ?? '-') ?></dd>
                    </div>
                </div>
                <div class="col-12">
                    <div class="request-field h-100">
                        <dt>Additional Requirements</dt>
                        <dd><ol class="ps-3 mb-0">
                            <?php foreach ($request_detail['additional_requirements'] ?? [] as $requirement): ?>
                                <li><?= esc($requirement) ?></li>
                            <?php endforeach; ?>
                        </ol></dd>
                    </div>
                </div>
                <div class="col-12">
                    <div class="request-field h-100">
                        <dt>Job description</dt>
                        <dd><ol class="ps-3 mb-0">
                            <?php foreach ($request_detail['job_description'] ?? [] as $description): ?>
                                <li><?= esc($description) ?></li>
                            <?php endforeach; ?>
                        </ol></dd>
                    </div>
                </div>
            </dl>
        </article>
        <article class="card p-3 mt-4">
            <h2>Organization Chart</h2>
            <div class="request-field d-flex align-items-center gap-2">
                <span class="request-pdf-icon" aria-hidden="true">&#128462;</span>
                <span><?= esc($request_detail['organization_chart'] ?? 'No file uploaded') ?></span>
            </div>
        </article>
    </div>
    <aside class="col-12 col-lg-4">
        <div class="card p-3">
            <h2>Milestone</h2>
            <ol class="request-timeline">
                <?php foreach ($approval_history as $milestone): ?>
                    <li><?= esc($milestone['note']) ?><small><?= esc($milestone['created_at']) ?></small></li>
                <?php endforeach; ?>
            </ol>
        </div>
    </aside>
</div>

