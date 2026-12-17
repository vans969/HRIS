<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'tb_user';
    protected $primaryKey = 'id_user';
    protected $allowedFields = [
        'username',
        'password',
        'status',
        'id_role',
        'nama_user',
        'id_unit',
        'id_dept',
        'id_jabatan'
    ];
    public function getUserById($user_id)
    {
        return $this->db->table('tb_user')
            ->select('tb_user.*, tb_unit.nama_unit')
            ->join('tb_unit', 'tb_unit.id_unit = tb_user.id_unit', 'left')
            ->where('tb_user.id_user', $user_id)
            ->get()
            ->getRowArray();
    }

    public function getUserBypermision($username)
    {
        return $this->db->table('tb_user u')
            // ->select('u.*')
            ->select('u.*, p.arm')
            ->join('tb_master_permission_apps p', 'p.id_user = u.id_user')
            ->where('u.username', $username)
            ->get()
            ->getRowArray();
    }


    public function getUserNotificationSettings($user_id, $app_code = 'arm')
    {
        $builder = $this->db->table('tb_master_settings_apps msa');

        $builder->select([
            'msa.id',
            'msa.app_code',
            'msa.code',
            'msa.name',
            'msa.description',
            'msa.category',
            'msa.icon',

            'uns.id AS user_notification_id',
            'uns.user_id',
            'uns.notification_type_id',
            'COALESCE(uns.is_enable, 1) AS is_enable',

            // Sleep Mode pakai datetime langsung
            'uns.start_date',
            'uns.end_date',

            'uns.created_at',
            'uns.created_by',
            'uns.update_at',
            'uns.update_by'
        ]);

        $builder->join(
            'tb_user_notification_settings uns',
            'uns.notification_type_id = msa.id AND uns.user_id = ' . (int) $user_id,
            'left'
        );

        $builder->where('msa.app_code', $app_code);
        $builder->orderBy('msa.id', 'ASC');

        return $builder->get()->getResultArray();
    }

    public function getUserNotificationSettingById($user_id, $notification_type_id)
    {
        $builder = $this->db->table('tb_user_notification_settings');

        $builder->where('user_id', $user_id);
        $builder->where('notification_type_id', $notification_type_id);

        return $builder->get()->getRowArray();
    }

    public function insertUserNotificationSetting($data)
    {
        return $this->db
            ->table('tb_user_notification_settings')
            ->insert($data);
    }

    public function updateUserNotificationSetting($id, $data)
    {
        return $this->db
            ->table('tb_user_notification_settings')
            ->where('id', $id)
            ->update($data);
    }




    // private $notification_api_url = "https://service.solar-archipelago.id/api/notification-event";
    private $notification_api_url = "http://whatsapp-service.test/api/notification-event";

    public function sendNotificationEvent($data)
    {
        $ch = curl_init($this->notification_api_url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($data),
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Accept: application/json',
            ],

            // Testing lokal/server kalau SSL error
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $response = curl_exec($ch);
        $error    = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        if ($error) {
            return [
                'status'  => 500,
                'success' => false,
                'message' => 'Connection failed: ' . $error,
                'data'    => null,
            ];
        }

        $decoded = json_decode($response, true);

        if (json_last_error() === JSON_ERROR_NONE) {
            return [
                'status'  => $httpCode,
                'success' => $httpCode >= 200 && $httpCode < 300,
                'message' => $decoded['message'] ?? 'API response received',
                'data'    => $decoded,
            ];
        }

        return [
            'status'  => $httpCode ?: 500,
            'success' => false,
            'message' => 'Invalid API response',
            'data'    => [
                'raw_response' => $response
            ],
        ];
    }



    public function getAccountStatistics()
    {
        $totalAccounts = $this->db->table('tb_user')->countAllResults();

        $activeAccounts = $this->db->table('tb_user')
            ->where('status', 1)
            ->countAllResults();

        $nonactiveAccounts = $this->db->table('tb_user')
            ->where('status', 0)
            ->countAllResults();

        return [
            'total'     => $totalAccounts,
            'active'    => $activeAccounts,
            'nonactive' => $nonactiveAccounts
        ];
    }
}
