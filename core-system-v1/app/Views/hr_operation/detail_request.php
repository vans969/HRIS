<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<?php
$stepLabels = [1 => 'Open', 2 => 'HR Screening', 3 => 'User Interview', 4 => 'Offering', 5 => 'Complete'];
$stepViews = [1 => 'open', 2 => 'hr_screening', 3 => 'user_interview', 4 => 'offering', 5 => 'complete'];
?>
<style>
    .main:has(.request-detail),
    .main>main:has(.request-detail) {
        background: #18191B !important;
    }

    .main>main:has(.request-detail)>.container-fluid {
        min-width: 0;
    }

    .request-detail {
        color: #EDEEF0;
        padding-bottom: 60px;
    }

    .request-detail .text-muted {
        color: #A9ADB7 !important;
    }

    .request-detail a {
        color: inherit;
    }

    .request-detail h1 {
        font-size: 23px;
        font-weight: 600;
    }

    .request-detail h2 {
        font-size: 17px;
        margin-bottom: 16px;
    }

    .request-detail .card {
        color: inherit;
        background: #161717;
        border: 1px solid #292B30;
        border-radius: 9px;
    }

    .request-detail .btn {
        font-size: 13px;
        padding: 10px 14px;
        border-radius: 5px;
    }

    .request-detail .btn-primary {
        background: #2C65EB;
        border-color: #2C65EB;
    }

    .request-detail .btn-outline-secondary {
        color: #EDEEF0;
        border-color: #292B30;
    }

    .request-status {
        font-size: 10px;
        background: #63748D;
    }

    .request-steps {
        display: flex;
        padding: 0;
        list-style: none;
        border: 1px solid #292B30;
        border-radius: 5px;
        overflow: auto;
    }

    .request-steps li {
        flex: 1;
        min-width: 130px;
        position: relative;
        background: #18191B;
    }

    .request-steps li.available {
        background: #1B202C;
    }

    .request-steps li:not(:last-child)::after {
        content: '';
        position: absolute;
        right: -13px;
        top: 9px;
        width: 46px;
        height: 46px;
        border-top: 1px solid #292B30;
        border-right: 1px solid #292B30;
        transform: rotate(45deg) skew(20deg, 20deg);
        background: inherit;
        z-index: 1;
        pointer-events: none;
    }

    .request-step {
        display: flex;
        position: relative;
        z-index: 2;
        flex-direction: column;
        gap: 5px;
        padding: 11px 20px;
        font-size: 11px;
        text-decoration: none;
    }

    .request-step-number {
        border: 1px solid #292B30;
        border-radius: 50%;
        width: 22px;
        height: 22px;
        display: grid;
        place-items: center;
        font-size: 9px;
    }

    .available .request-step-number {
        border-color: #2C65EB;
    }

    .completed .request-step-number {
        background: #2C65EB;
        color: white;
    }

    .locked {
        color: #A9ADB7;
    }

    .request-field {
        background: #202125;
        border-radius: 15px;
        padding: 11px 10px;
        min-height: 68px;
    }

    .request-field dt {
        font-size: 13px;
        color: #A9ADB7;
        font-weight: 400;
        margin-bottom: 5px;
    }

    .request-field dd {
        font-size: 14px;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .request-field dd li {
        list-style: decimal;
    }

    .request-pdf-icon {
        display: inline-grid;
        place-items: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        color: #E91363;
        background: #E913631A;
        font-size: 23px;
    }

    .request-detail hr {
        background: #292B30;
        opacity: 1;
        margin: 18px 0 22px;
    }

    .request-timeline {
        list-style: none;
        padding-left: 20px;
        margin: 0;
    }

    .request-timeline li {
        position: relative;
        padding-bottom: 17px;
        font-size: 14px;
    }

    .request-timeline li::before {
        content: '';
        width: 11px;
        height: 11px;
        background: #2C65EB;
        border-radius: 50%;
        position: absolute;
        left: -20px;
        top: 4px;
    }

    .request-timeline li:not(:last-child)::after {
        content: '';
        border-left: 1px dashed #292B30;
        position: absolute;
        left: -15px;
        top: 18px;
        bottom: 0;
    }

    .request-timeline small {
        display: block;
        margin-top: 6px;
        font-size: 11px;
        color: #A9ADB7;
    }
</style>
<section class="request-detail">
    <a class="d-inline-block small mb-4" href="<?= base_url('ManpowerRequest') ?>">&lsaquo; Back</a>
    <header class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-1">
                <h1 class="mb-0"><?= esc($request_detail['job_title']) ?></h1>
                <span class="badge request-status"><?= esc($stepLabels[$current_step]) ?></span>
            </div>
            <p class="small text-muted mb-0">Submitted by <?= esc($request_detail['created_by']) ?> at <?= esc($request_detail['created_date']) ?></p>
        </div>
        <?php if ($selected_step === 1): ?>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary" disabled>Export PDF</button>
                <?php if ($current_step === 1): ?>
                    <form method="post" action="<?= esc(base_url('ManpowerRequest/advanceRequest/' . rawurlencode($request_id)), 'attr') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="current_step" value="<?= $current_step ?>">
                        <button class="btn btn-primary" type="submit">Move to HR Screening</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </header>
    <ol class="request-steps mb-4">
        <?php foreach ($stepLabels as $number => $label): ?>
            <li class="<?= $number <= $current_step ? 'available' : 'locked' ?> <?= $number < $current_step ? 'completed' : '' ?>">
                <?php if ($number <= $current_step): ?>
                    <a class="request-step" href="<?= esc(base_url('ManpowerRequest/detailRequest/' . rawurlencode($request_id)) . '?step=' . $number, 'attr') ?>" <?= $number === $selected_step ? 'aria-current="step"' : '' ?>>
                        <span class="request-step-number"><?= sprintf('%02d', $number) ?></span><?= esc($label) ?>
                    </a>
                <?php else: ?>
                    <span class="request-step" aria-disabled="true"><span class="request-step-number"><?= sprintf('%02d', $number) ?></span><?= esc($label) ?></span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
    <?= $this->include('hr_operation/steps/' . $stepViews[$selected_step]) ?>
</section>
<?= $this->endSection() ?>