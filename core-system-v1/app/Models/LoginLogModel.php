<?php

namespace App\Models;

use CodeIgniter\Model;


class LoginLogModel extends Model
{
    // SIMPAN LOGIN
    public function saveLogin($idUser)
    {
        $data = [
            'id_user'    => $idUser,
            'session_id' => session_id(),
            'ip_address' => service('request')->getIPAddress(),
            'user_agent' => (string) service('request')->getUserAgent(),
            'login_at'   => date('Y-m-d H:i:s'),
            'logout_at'  => null,
            'status'     => 'login'
        ];

        $builder = $this->db->table('tb_log');

        $builder->insert($data);

        return $this->db->insertID();
    }

    // UPDATE LOGOUT
    public function saveLogout($idLog, $idUser)
    {
        return $this->db->table('tb_log')
            ->where('id_log', $idLog)
            ->where('id_user', $idUser)
            ->where('status', 'login')
            ->update([
                'logout_at' => date('Y-m-d H:i:s'),
                'status'    => 'logout'
            ]);
    }

    // AMBIL LOG LOGIN BESERTA DATA USER
    public function getLoginLogs()
    {
        return $this->db->table('tb_log l')
            ->select('
                l.id_log,
                l.id_user,
                l.session_id,
                l.ip_address,
                l.user_agent,
                l.login_at,
                l.logout_at,
                l.status,
                u.username,
                u.email
            ')
            ->join('tb_user u', 'u.id_user = l.id_user', 'left')
            ->orderBy('l.login_at', 'DESC')
            ->orderBy('l.id_log', 'DESC')
            ->get()
            ->getResultArray();
    }

    // STATISTIK BROWSER
    public function getBrowserStatistics()
    {
        $logs = $this->db->table('tb_log')
            ->select('user_agent')
            ->get()
            ->getResultArray();

        $stats = [
            'chrome'  => 0,
            'edge'    => 0,
            'firefox' => 0,
            'other'   => 0
        ];

        foreach ($logs as $log) {
            $agent = strtolower($log['user_agent'] ?? '');

            if (
                strpos($agent, 'edg/') !== false ||
                strpos($agent, 'edga/') !== false ||
                strpos($agent, 'edgios/') !== false
            ) {
                $stats['edge']++;
            } elseif (
                strpos($agent, 'firefox/') !== false ||
                strpos($agent, 'fxios/') !== false
            ) {
                $stats['firefox']++;
            } elseif (
                strpos($agent, 'chrome/') !== false ||
                strpos($agent, 'crios/') !== false
            ) {
                $stats['chrome']++;
            } else {
                $stats['other']++;
            }
        }

        return $stats;
    }
}
