public function process_files_kwh()
{
$source_dir = './uploads/ippi/kwh/';
$destination_dir = './uploads/recycle/';

$files = scandir($source_dir);

foreach ($files as $file) {

if ($file !== '.' && $file !== '..') {

if (pathinfo($file, PATHINFO_EXTENSION) === 'csv') {

$file_path = $source_dir . $file;

$kode_project = $this->extractCode($file);
$sn = $this->extractCodeSn($file);

// Pembacaan CSV existing
if ((string) $sn === '303385') {

$reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();
$reader->setDelimiter(',');
$reader->setEnclosure('"');
$reader->setInputEncoding('UTF-8');

$spreadsheet = $reader->load($file_path);

} else {

$spreadsheet = IOFactory::load($file_path);
}

$sheetData = $spreadsheet
->getActiveSheet()
->toArray(null, false, false, true);

if ($sn == "303385") {

$mac_address = '303385';

// ======================================
// INSERT DATA RAW 10 DETIK
// ======================================

foreach ($sheetData as $key => $row) {

if ($key == 1) {
continue;
}

if (empty($row['A'])) {
continue;
}

$date = $row['A'];
$date_new = date('Y-m-d', strtotime($date));
$upload_at = date('Y-m-d H:i:s');

$irradiance = $row['B'];
$tempc = $row['C'] / 10;

// Cek duplikat RAW
$existing_raw = $this->dbsensor
->where('url_akses', $kode_project)
->where('mac_address', $mac_address)
->where('date', $date)
->limit(1)
->get('tbl_detail_cuaca_raw')
->row_array();

if ($existing_raw) {
continue;
}

$insert_data = array(
'url_akses' => $kode_project,
'tempf' => $tempc,
'module_temp' => 0,
'solarradiation' => $irradiance,
'date' => $date,
'upload_at' => $upload_at,
'date_new' => $date_new,
'mac_address' => $mac_address,
'windspeedmph' => null,
'is_ba' => 'No',
'status_migrate' => 0,
'migrated_at' => null
);

$insert = $this->dbsensor->insert(
'tbl_detail_cuaca_raw',
$insert_data
);

if (!$insert) {
continue 2;
}
}

} else {

foreach ($sheetData as $key => $row) {

if ($key == 1) {
// Skip baris pertama jika itu header
continue;
}

$cluster = $this->db->get_where('tb_cluster_monitoring', ['kode_project' => $kode_project])->row_array();
if ($cluster) {
$id_cluster = $cluster['id_cluster'];
} else {
$id_cluster = 0;
}


$plts_price = $this->db->order_by('id_price', 'DESC')->limit(1)->select('harga')->get_where('tbl_price_plts', ['kode_project' => $kode_project])->row_array();
if ($plts_price) {
$plts_price = $plts_price['harga'];
} else {
$plts_price = 0;
}

$pln_price = $this->db->order_by('id_price', 'DESC')->limit(1)->select('harga')->get_where('tbl_price_pln', ['kode_project' => $kode_project])->row_array();

if ($pln_price) {
$pln_price = $pln_price['harga'];
} else {
$pln_price = 0;
}

$fkmdata = $this->db->get_where('tb_project', ['url_akses' => $kode_project])->row_array();

if ($fkmdata) {
$fkm = $fkmdata['fkm'];
$fkm_pembanding = $fkmdata['fkm_pembanding'];
} else {
$fkm = 1;
$fkm_pembanding = 1;
}


$jam = date('H:i:s', strtotime($row['A']));
$date = date('Y-m-d', strtotime($row['A']));
$created = $row['A'];

// EXPORT
$kwh_exp_lbp = $row['E'] * 1000;
$kwh_exp_bp = $row['F'] * 1000;
// $kwh_exp_total = ($kwh_exp_bp + $kwh_exp_lbp);
$kwh_exp_total = $row['G'] * 1000;

// IMPORT
$kwh_imp_lbp = $row['B'];
$kwh_imp_bp = $row['C'];
// $kwh_imp_total = ($kwh_imp_lbp + $kwh_imp_bp) * 1000;
$kwh_imp_total = $row['D'] * 1000;

// Tegangan
$tegangan_r = $row['H'];
$tegangan_s = $row['I'];
$tegangan_t = $row['J'];

// arus
$arus_r = $row['K'];
$arus_s = $row['L'];
$arus_t = $row['M'];

$frequency = $row['S'];
$cos_q = $row['R'];


$exp_kvarh_total = $row['N'];
$imp_kvarh_total = $row['O'];

$daya_aktif = $row['P'] * 1000;


$daya_reaktif = $row['Q'];


// Sesuaikan dengan kolom yang ada di tabel database
$insert_data = array(
'kode_project' => $kode_project,
'price_plts' => $plts_price,
'price_pln' => $pln_price,
'fkm_utama' => $fkm,
'fkm_pembanding' => $fkm_pembanding,
'kwh_exp_lbp' => $kwh_exp_lbp,
'kwh_exp_bp' => $kwh_exp_bp,
'kwh_export' => $kwh_exp_total,
'kwh_imp_lbp' => $kwh_imp_lbp * 1000,
'kwh_imp_bp' => $kwh_imp_bp * 1000,
'kwh_import' => $kwh_imp_total,
'arus_r' => $arus_r,
'arus_s' => $arus_s,
'arus_t' => $arus_t,
'tegangan_r' => $tegangan_r,
'tegangan_s' => $tegangan_s,
'tegangan_t' => $tegangan_t,
'frequency' => $frequency,
'exp_kvarh_total' => $exp_kvarh_total,
'imp_kvarh_total' => $imp_kvarh_total,
'daya_aktif' => $daya_aktif,
'daya_reaktif' => $daya_reaktif,
'cos_q' => $cos_q,
'total_kw' => $daya_aktif,
'date' => $date,
'time' => $jam,
'created' => $created,
'created_sistem' => $created,
'id_cluster' => $id_cluster
);

if ($kode_project == "AculinkKanan") {

} else {

$insert_kwh_data = $this->dbmeter->insert('tbl_monitoring_kwh', $insert_data);

if ($insert_kwh_data) {
$this->backupNasApiAfterInsert(
$this->dbmeter,
'tbl_monitoring_kwh',
'db_energymeter',
'tbl_monitoring_kwh',
$insert_data
);
}
}
}
}

// Setelah proses, hapus file CSV
if (unlink($file_path)) {
echo "File $file berhasil diproses dan dihapus.<br>";
} else {
echo "Gagal menghapus file $file.<br>";
}
}
}
}

// ======================================
// AVERAGE RAW 5 MENIT
// ======================================

$mac_address = '303385';

// Ambil project yang memiliki RAW belum dimigrasi
$projects = $this->dbsensor
->distinct()
->select('url_akses')
->where('mac_address', $mac_address)
->where('status_migrate', 0)
->get('tbl_detail_cuaca_raw')
->result_array();

foreach ($projects as $project) {

$kode_project = $project['url_akses'];

// Ambil timestamp RAW terakhir
$latest = $this->dbsensor
->select('date')
->where('url_akses', $kode_project)
->where('mac_address', $mac_address)
->order_by('date', 'DESC')
->limit(1)
->get('tbl_detail_cuaca_raw')
->row_array();

if (!$latest) {
continue;
}

// Batas periode berdasarkan waktu data RAW
$cutoff = date(
'Y-m-d H:i:s',
floor(strtotime($latest['date']) / 300) * 300
);

for ($i = 0; $i < 100; $i++) {

    // Ambil data RAW yang belum dimigrasi
    $pending=$this->dbsensor
    ->select('date')
    ->where('url_akses', $kode_project)
    ->where('mac_address', $mac_address)
    ->where('status_migrate', 0)
    ->where('date <', $cutoff)
        ->order_by('date', 'ASC')
        ->limit(1)
        ->get('tbl_detail_cuaca_raw')
        ->row_array();

        if (!$pending) {
        break;
        }

        // Tentukan periode 5 menit
        $timestamp = floor(
        strtotime($pending['date']) / 300
        ) * 300;

        $start_date = date('Y-m-d H:i:s', $timestamp);
        $end_date = date('Y-m-d H:i:s', $timestamp + 300);

        // Ambil seluruh RAW dalam periode 5 menit
        $rows = $this->dbsensor
        ->where('url_akses', $kode_project)
        ->where('mac_address', $mac_address)
        ->where('date >=', $start_date)
        ->where('date <', $end_date)
            ->get('tbl_detail_cuaca_raw')
            ->result_array();

            if (empty($rows)) {
            break;
            }

            // ======================================
            // AVERAGE MANUAL
            // ======================================

            $total_irradiance = 0;
            $count_irradiance = 0;

            $total_temp = 0;
            $count_temp = 0;

            $pending_dates = array();

            foreach ($rows as $row) {

            if (
            is_numeric($row['solarradiation']) &&
            $row['solarradiation'] != 0
            ) {
            $total_irradiance += $row['solarradiation'];
            $count_irradiance++;
            }

            if (
            is_numeric($row['tempf']) &&
            $row['tempf'] != 0
            ) {
            $total_temp += $row['tempf'];
            $count_temp++;
            }

            if ($row['status_migrate'] == 0) {
            $pending_dates[] = $row['date'];
            }
            }

            $irradiance = $count_irradiance > 0
            ? round($total_irradiance / $count_irradiance, 3)
            : null;

            $tempc = $count_temp > 0
            ? round($total_temp / $count_temp, 3)
            : null;

            // ======================================
            // INSERT DATA AVERAGE 5 MENIT
            // ======================================

            $insert_data = array(
            'url_akses' => $kode_project,
            'tempf' => $tempc,
            'module_temp' => 0,
            'solarradiation' => $irradiance,
            'date' => $start_date,
            'upload_at' => date('Y-m-d H:i:s'),
            'date_new' => date('Y-m-d', $timestamp),
            'mac_address' => $mac_address
            );

            $existing = $this->db
            ->where('url_akses', $kode_project)
            ->where('mac_address', $mac_address)
            ->where('date', $start_date)
            ->limit(1)
            ->get('tbl_detail_cuaca')
            ->row_array();

            if ($existing) {

            $insert = $this->db
            ->where(
            'id_detail_cuaca',
            $existing['id_detail_cuaca']
            )
            ->update(
            'tbl_detail_cuaca',
            $insert_data
            );

            } else {

            $insert = $this->db->insert(
            'tbl_detail_cuaca',
            $insert_data
            );

            if ($insert) {
            $this->backupNasApiAfterInsert(
            $this->db,
            'tbl_detail_cuaca',
            'db_smart',
            'tbl_detail_cuaca',
            $insert_data
            );
            }
            }

            // Update status RAW setelah berhasil
            if ($insert && !empty($pending_dates)) {

            $update = $this->dbsensor
            ->where('url_akses', $kode_project)
            ->where('mac_address', $mac_address)
            ->where('status_migrate', 0)
            ->where_in('date', $pending_dates)
            ->update(
            'tbl_detail_cuaca_raw',
            array(
            'status_migrate' => 1,
            'migrated_at' => date('Y-m-d H:i:s')
            )
            );

            if (!$update) {
            break;
            }

            } else {

            break;
            }
            }
            }
            }