<?php
$months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$formatDate = static function ($value) use ($months, $days): string {
    $time = strtotime((string) $value);
    return $time ? $days[(int) date('w', $time)] . ', ' . date('j', $time) . ' ' . $months[(int) date('n', $time)] . ' ' . date('Y', $time) : '-';
};
$approvalDate = null;
$issuedDate = null;
foreach ($letter['milestones'] as $milestone) {
    if ((int) $milestone['status'] === 1 && $approvalDate === null) {
        $approvalDate = $milestone['created_at'];
    }
    if ((int) $milestone['status'] === 2 && $issuedDate === null) {
        $issuedDate = $milestone['created_at'];
    }
}
$rawDescription = (string) ($letter['Description'] ?? '');
$rawDescription = preg_replace('/<\s*li\b[^>]*>/i', "\n• ", $rawDescription);
$rawDescription = preg_replace('/<\s*\/?\s*(?:br|p|div|ol|ul)\b[^>]*>/i', "\n", $rawDescription);
$description = trim(html_entity_decode(strip_tags($rawDescription), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
?>
<style>
    body { font-family: sans-serif; font-size: 10pt; color: #171717; }
    h1 { text-align: center; font-size: 14pt; margin: 5px 0 1px; }
    .number { text-align: center; font-size: 10pt; margin-bottom: 21px; }
    p { line-height: 1.5; margin: 0 0 9px; }
    table { width: 100%; border-collapse: collapse; margin: 8px 0 17px; }
    .employees th, .employees td { border: 1px solid #333; padding: 6px; text-align: left; }
    .employees th { background: #f1f1f1; }
    .details td { vertical-align: top; padding: 2px 3px; }
    .details td:first-child { width: 155px; }
    .details td:nth-child(2) { width: 8px; }
    .signature { margin-top: 26px; width: 240px; text-align: left; }
    .signature-name { margin-top: 65px; font-weight: bold; text-decoration: underline; }
</style>
<h1>SURAT TUGAS</h1>
<div class="number">No. <?= esc($letter['assignment_letter_id'] ?: '-') ?></div>

<p>Dengan Hormat,</p>
<p>Sehubungan dengan kebutuhan operasional dan pelaksanaan tugas perusahaan, dengan ini kami menugaskan karyawan berikut:</p>
<table class="employees">
    <thead><tr><th width="6%">No</th><th>Nama</th><th>NIP</th><th>Jabatan</th><th>Departemen / Unit</th></tr></thead>
    <tbody>
    <?php foreach ($letter['people'] as $index => $person): ?>
        <tr>
            <td><?= $index + 1 ?></td>
            <td><?= esc($person['nama_user']) ?></td>
            <td><?= esc($person['nip'] ?: '-') ?></td>
            <td><?= esc($person['job_title'] ?: ($person['nama_jabatan'] ?: '-')) ?></td>
            <td><?= esc($person['employee_division'] ?: ($person['nama_unit'] ?: '-')) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<p>Untuk melaksanakan perjalanan dinas dengan rincian sebagai berikut:</p>
<table class="details">
    <tr><td>Tujuan Perjalanan</td><td>:</td><td><?= esc($letter['purpose'] ?: '-') ?></td></tr>
    <tr><td>Lokasi</td><td>:</td><td><?= esc($letter['nama_project'] ?: '-') ?><?= !empty($letter['project_address']) ? ', ' . esc($letter['project_address']) : '' ?></td></tr>
    <tr><td>Tanggal Keberangkatan</td><td>:</td><td><?= esc($formatDate($letter['departure_date'])) ?></td></tr>
    <tr><td>Tanggal Kembali</td><td>:</td><td><?= esc($formatDate($letter['return_date'])) ?></td></tr>
    <tr><td>Uraian Tugas/Kegiatan</td><td>:</td><td><?= nl2br(esc($description ?: '-')) ?></td></tr>
</table>

<p>Demikian surat tugas ini dibuat untuk dapat dilaksanakan dengan penuh tanggung jawab.</p>
<div class="signature">
    <div>Jakarta, <?= esc(preg_replace('/^[^,]+, /', '', $formatDate($issuedDate ?: $approvalDate ?: $letter['created_at']))) ?></div>
    <div class="signature-name"><?= esc($letter['director_name']) ?></div>
    <div>Direktur</div>
</div>
