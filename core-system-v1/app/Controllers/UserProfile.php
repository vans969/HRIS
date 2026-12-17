<?php

namespace App\Controllers;

use Config\Database;
use App\Models\UserModel;

class UserProfile extends BaseController
{
    protected $db;
    protected $UserModel;


    public function __construct()
    {
        $this->db = Database::connect();
        $this->UserModel = new UserModel();
    }


    public function index($type = 'edit_profile'): string
    {
        $session   = session();
        $code_app = 'arm';
        $data['code_app'] = $code_app;
        $data['title'] = "Profile";
        $data['side_title'] = "Profile";
        $id_user = session()->get('id_user');
        $data['role_app'] = session()->get('role_app');
        // $data['project'] = $this->DashboardModel->getprojectbycategory();

        $data['type'] = $type;
        $data['user'] = $this->UserModel->getUserById($id_user);

        // Notification Settings (master + user setting)
        $data['notification_settings'] = $this->UserModel->getUserNotificationSettings($id_user, $code_app);


        return view('profile/index', $data);
    }
    public function save()
    {
        $id_user = session()->get('id_user');
        $file    = $this->request->getFile('profile_image');
        $removeImage  = $this->request->getPost('remove_image');

        $dataUpdate = [
            'nama_user' => $this->request->getPost('nama_user'),
            'email'     => $this->request->getPost('email'),
            'no_hp'     => $this->request->getPost('no_hp'),
        ];
        // kalau user klik delete
        if ($removeImage == '1') {
            $dataUpdate['profile_image']      = null;
            $dataUpdate['profile_image_name'] = null;
            $dataUpdate['profile_image_mime'] = null;
        }

        // kalau user pilih file baru, override delete
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $allowedMime = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
            $mimeType    = $file->getMimeType();

            if (!in_array($mimeType, $allowedMime)) {
                return redirect()->back()->with('error', 'Format file harus JPG, JPEG, PNG, atau WEBP');
            }

            if ($file->getSize() > 2 * 1024 * 1024) {
                return redirect()->back()->with('error', 'Ukuran file maksimal 2 MB');
            }

            $dataUpdate['profile_image']      = file_get_contents($file->getTempName());
            $dataUpdate['profile_image_name'] = $file->getClientName();
            $dataUpdate['profile_image_mime'] = $mimeType;
        }
        $this->UserModel->updateUserProfile($id_user, $dataUpdate);
        session()->setFlashdata('messageAlert', $this->messageAlert('success', 'Success'));
        return redirect()->back();

        // return redirect()->to(base_url('UserProfile'))->with('success', 'Profile berhasil disimpan');
    }

    public function image($id_user)
    {
        $user = $this->UserModel->getUserById($id_user);

        if (!$user || empty($user['profile_image'])) {
            return $this->response->setStatusCode(404, 'Image not found');
        }

        return $this->response
            ->setHeader('Content-Type', $user['profile_image_mime'])
            ->setBody($user['profile_image']);
    }

    public function changePassword()
    {
        $id_user = session()->get('id_user');

        $oldPassword     = trim($this->request->getPost('old_password'));
        $newPassword     = trim($this->request->getPost('new_password'));
        $confirmPassword = trim($this->request->getPost('confirm_password'));

        $user = $this->UserModel->getUserById($id_user);

        if (empty($oldPassword) || empty($newPassword) || empty($confirmPassword)) {
            session()->setFlashdata(
                'messageAlert',
                $this->messageAlert('error', 'All password fields must be filled')
            );
            return redirect()->back();
        }

        // cek old password bcrypt
        if (!password_verify($oldPassword, $user['password'])) {
            session()->setFlashdata(
                'messageAlert',
                $this->messageAlert('error', 'Old password is incorrect')
            );
            return redirect()->back();
        }

        // cek password baru dan confirm
        if ($newPassword !== $confirmPassword) {
            session()->setFlashdata(
                'messageAlert',
                $this->messageAlert('error', 'New password and confirmation do not match')
            );
            return redirect()->back();
        }

        // optional: cegah password baru sama dengan password lama
        if (password_verify($newPassword, $user['password'])) {
            session()->setFlashdata(
                'messageAlert',
                $this->messageAlert('warning', 'New password must be different from old password')
            );
            return redirect()->back();
        }

        $newHashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        $this->UserModel->updateUserProfile($id_user, [
            'password' => $newHashedPassword
        ]);

        session()->setFlashdata(
            'messageAlert',
            $this->messageAlert('success', 'Password changed successfully')
        );

        return redirect()->back();
    }



    /**
     * Toggle notification ON / OFF
     */
    public function updateNotificationSetting()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Invalid request'
            ]);
        }

        $session = session();

        $id_user = $session->get('id_user');

        $notification_type_id = $this->request->getPost('notification_type_id');
        $is_enable            = $this->request->getPost('is_enable');

        if (empty($notification_type_id)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Notification type required'
            ]);
        }

        // Check existing setting
        $existing = $this->UserModel->getUserNotificationSettingById($id_user, $notification_type_id);

        $payload = [
            'user_id' => $id_user,
            'notification_type_id' => $notification_type_id,
            'is_enable' => (int) $is_enable,
            'update_at' => date('Y-m-d H:i:s'),
            'update_by' => $id_user,
        ];

        if ($existing) {
            // Update existing
            $this->UserModel->updateUserNotificationSetting($existing['id'], $payload);
        } else {
            // Insert new
            $payload['created_at'] = date('Y-m-d H:i:s');
            $payload['created_by'] = $id_user;

            $this->UserModel->insertUserNotificationSetting($payload);
        }

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Notification setting updated successfully'
        ]);
    }


    /**
     * Sleep Mode Save
     */
    public function updateSleepMode()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Invalid request'
            ]);
        }

        $id_user = session()->get('id_user');

        $notification_type_id = $this->request->getPost('notification_type_id');

        $start_date = $this->request->getPost('start_date');
        $end_date   = $this->request->getPost('end_date');
        $start_time = $this->request->getPost('start_time');
        $end_time   = $this->request->getPost('end_time');

        if (
            empty($notification_type_id) ||
            empty($start_date) ||
            empty($end_date) ||
            empty($start_time) ||
            empty($end_time)
        ) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Required field missing'
            ]);
        }

        // Gabungkan 4 input modal menjadi 2 kolom timestamp DB
        $start_datetime = date('Y-m-d H:i:s', strtotime($start_date . ' ' . $start_time));
        $end_datetime   = date('Y-m-d H:i:s', strtotime($end_date . ' ' . $end_time));

        $existing = $this->UserModel->getUserNotificationSettingById($id_user, $notification_type_id);

        $payload = [
            'user_id' => $id_user,
            'notification_type_id' => $notification_type_id,
            'is_enable' => 1,
            'start_date' => $start_datetime,
            'end_date' => $end_datetime,
            'update_at' => date('Y-m-d H:i:s'),
            'update_by' => $id_user,
        ];

        if ($existing) {
            $this->UserModel->updateUserNotificationSetting($existing['id'], $payload);
        } else {
            $payload['created_at'] = date('Y-m-d H:i:s');
            $payload['created_by'] = $id_user;

            $this->UserModel->insertUserNotificationSetting($payload);
        }

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Sleep mode updated successfully'
        ]);
    }





    public function rejectPreliminaryMeeting()
    {
        $session = session();
        $id_preliminary = $this->request->getPost('id_preliminary');
        $id_project = $this->request->getPost('id_project');
        $notes = $this->request->getPost('notes');
        $idUser = $session->get('id_user') ?? 0;
        $db      = \Config\Database::connect();

        $this->engModel->updatePreliminaryStatus($id_preliminary, 2, $notes, $idUser);

        // kirim wa ke requester
        $no_hp_user_manager = $db->table('tb_user')
            ->where('id_user', 6)
            ->get()
            ->getRow('no_hp');
        $data_user_manager = $db->table('tb_user')
            ->where('id_user', 6)
            ->get()
            ->getRow('nama_user');
        $project_pic = $db->table('tb_project p')
            ->join('tb_pic_eng_process pep', 'pep.id_project = p.id_project', 'LEFT')
            ->where('p.id_project', $id_project)
            ->select('pep.id_pic')
            ->get()
            ->getRowArray();
        $no_hp_user_creator = $db->table('tb_user')
            ->where('id_user', $project_pic['id_pic'])
            ->get()
            ->getRow('no_hp');
        $data_user_creator = $db->table('tb_user')
            ->where('id_user', $project_pic['id_pic'])
            ->get()
            ->getRow('nama_user');

        $id_project_encrypted = encrypt_url($id_project);
        $link_destination = base_url("project-information/$id_project_encrypted/2");
        $link = base_url('backoffice/fromservice/' . $project_pic['id_pic'] . '/' . encrypt_url($link_destination));
        $now = date('Y-m-d H:i:s');

        $data2 = [
            // 'user_id'      => $data_user_manager['id_user'],
            'user_id'      => $project_pic['id_pic'],
            'approve_link' => $link,
            'redirect_login' => "https://ieps.solar-archipelago.id/",
            'session'    => $now
        ];

        // Encrypt pakai base64 + serialize (atau openssl)
        $token = urlencode(base64_encode(json_encode($data2)));

        $link2 = "https://service.solar-archipelago.id/verify-password?token={$token}";

        $pesan = "*PRELIMINARY MEETING REJECTION*%0a%0a"
            . "Dear *$data_user_creator*,%0a%0a"
            . "Your *Preliminary Meeting* submission has been *rejected* by *$data_user_manager*.%0a%0a"
            . "*Reason for Rejection:*%0a"
            . "$notes%0a%0a"
            . "Please review the details and make necessary updates via the link below:%0a"
            . "{$link2}%0a%0a";
        $title_notif = 'PRELIMINARY MEETING REJECTION';
        $receive = null;
        $sender = 6;
        $notif_message = 'Your Preliminary Meeting submission has been rejected by ' . $data_user_manager;
        // $this->engModel->addNotif($receive, $title_notif, $notif_message, $sender);

        // $result = $this->SendwaModel->whatsappVerificationApps($pesan, $no_hp_user);
        // $this->engModel->whatsappVerificationApps($pesan, $no_hp_user_creator);
        $this->UserModel->sendNotificationEvent([
            'app_code'    => 'hope',
            'type_code'   => 'create',
            'recipient'   => $project_pic['id_pic'],
            'subject'     => $title_notif,
            'message'     => $notif_message,
            'action_link' => $link2,
            'final_link' => $link_destination,
            'created_by'  => $sender,
            'no_hp'       => $no_hp_user_creator,
            'wa_message'  => $pesan,
        ]);

        $message = 'Data rejected successfully';
        $session->setFlashdata('messageAlert', $this->messageAlert('success', $message));

        return redirect()->to(base_url('project-information/' . encrypt_url($id_project) . '/2'));
    }

    public function actionMilestone($id_invoice, $status, $type = null)
    {

        $id_invoice = decrypt_url($id_invoice);
        $notes = $this->request->getPost('notes');
        $nama_user = session()->get('nama_user');

        $data['invoice'] = $this->dbsmart->table('tb_invoice')
            ->where('id_invoice', $id_invoice)
            ->get()
            ->getRowArray();

        $id_project = $data['invoice']['id_project'];
        $no_invoice = $data['invoice']['no_invoice'];

        $get_project = $this->dbsmart->table('tb_project')
            ->select('category,nama_project')
            ->where('id_project', $id_project)
            ->get()
            ->getRowArray();

        $category = $get_project['category'];
        $nama_project = $get_project['nama_project'];

        helper('approve2_helper');
        helper('filesystem');


        if ($status == 4) {
            $photoPath = FCPATH . 'uploads/invoice_evidence/';
            $photoFile = $this->request->getFile('upload_evidence');
            $photoName = null;

            // Upload gambar
            if ($photoFile && $photoFile->isValid() && !$photoFile->hasMoved()) {
                $ext = strtolower($photoFile->getClientExtension());
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'])) {
                    $photoName = uniqid('invoice_evidence_') . '.' . $ext;
                    $photoFile->move($photoPath, $photoName);
                }
            }
            $notes = $photoName;
        } elseif ($status == 5) {
            $photoPath = FCPATH . 'uploads/paid/';
            $photoFile = $this->request->getFile('upload_paid');
            $photoName = null;

            // Upload gambar
            if ($photoFile && $photoFile->isValid() && !$photoFile->hasMoved()) {
                $ext = strtolower($photoFile->getClientExtension());
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'])) {
                    $photoName = uniqid('paid_') . '.' . $ext;
                    $photoFile->move($photoPath, $photoName);
                }
            }
            $notes = $photoName;
            $subject   = "Invoice $no_invoice has been paid";
            $msg       = "Invoice $no_invoice has been paid";

            // ID Creator
            $id_receiver = $data['invoice']['created_by'];

            // method lama tetap dipakai
            // $this->sendNotif($subject, $msg);
            $this->sendNotif($id_receiver, $subject, $msg);
        }



        // jika submit awal → insert dua type
        if ($status == 1) {
            $data_ba_site = [
                'id_invoice' => $id_invoice,
                'notes' => $notes,
                'type' => 2,
                'status' => ($status == 6) ? status($status) . " By $nama_user" : status($status),
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => $nama_user,
            ];
            $insert = $this->dbsmart->table('tb_milestone_invoice')->insert($data_ba_site);
            $subject   = "Invoice $no_invoice has been submitted";
            $msg       = "Invoice $no_invoice has been submitted";

            // ID AMM
            $id_receiver = 13;

            $this->sendNotif($id_receiver, $subject, $msg);
        } else {
            if ($status == 6) {
                $subject   = "Invoice $no_invoice has been rejected by  $nama_user";
                $msg       = "Invoice $no_invoice has been rejected by  $nama_user";

                // ID Creator
                $id_receiver = $data['invoice']['created_by'];

                // $this->sendNotif($id_receiver, $subject, $msg);

                // ==============================
                // NOTIFICATION API: APPROVE / REJECT
                // Send to all user id_unit = 26
                // ==============================
                if (in_array((int)$status, [2, 3, 6])) {

                    if ((int)$status === 6) {
                        $type_code = 'rejected';
                        $subject   = "Invoice Rejected!";
                        $msg       = "Invoice #{$no_invoice} has been rejected by {$nama_user}.";
                        $waTitle   = "*INVOICE REJECTED*";
                    } else {
                        $type_code = 'approved';
                        $subject   = "Invoice Approved!";
                        $msg       = "Invoice #{$no_invoice} has been approved.";
                        $waTitle   = "*INVOICE APPROVED*";
                    }

                    // Kalau status 3 tetap generate PDF
                    if ((int)$status === 3) {
                        $this->generatePdf($id_invoice);
                    }

                    $id_invoice_encrypt = encrypt_url($id_invoice);

                    $link_destination = base_url(
                        'invoice/invoicelist/detailinvoice/' . $id_invoice_encrypt
                    );

                    // Ambil semua user id_unit = 26 dari db2
                    $targetUsers = $this->db2->table('tb_user')
                        ->select('id_user, nama_user, no_hp')
                        ->where('id_unit', 26)
                        ->get()
                        ->getResultArray();

                    $sentUsers = [];

                    foreach ($targetUsers as $userTarget) {

                        if (empty($userTarget['id_user'])) {
                            continue;
                        }

                        if (in_array($userTarget['id_user'], $sentUsers)) {
                            continue;
                        }

                        $sentUsers[] = $userTarget['id_user'];

                        $link = base_url(
                            'backoffice/fromservice/' .
                                $userTarget['id_user'] . '/' .
                                encrypt_url($link_destination)
                        );

                        $dataToken = [
                            'user_id'        => $userTarget['id_user'],
                            'approve_link'   => $link,
                            'redirect_login' => base_url(),
                            'session'        => date('Y-m-d H:i:s')
                        ];

                        $token = urlencode(base64_encode(json_encode($dataToken)));
                        $link2 = "https://service.solar-archipelago.id/verify-password?token={$token}";

                        $pesanRaw = "{$waTitle}\n\n"
                            . "Dear *" . ($userTarget['nama_user'] ?? 'User') . "*,\n\n"
                            . "{$msg}\n\n"
                            . "*Invoice:* {$no_invoice}\n"
                            . "*Project:* {$nama_project}\n\n"
                            . "Please check the detail via the link below:\n"
                            . "{$link2}\n\n";

                        $pesan = urlencode($pesanRaw);

                        $this->UserModel->sendNotificationEvent([
                            'app_code'    => 'arm',
                            'type_code'   => $type_code,
                            'recipient'   => $userTarget['id_user'],
                            'subject'     => $subject,
                            'message'     => $msg,
                            'action_link' => $link2,
                            'final_link'  => $link_destination,
                            'created_by'  => session()->get('id_user'),
                            'no_hp'       => $userTarget['no_hp'] ?? null,
                            'wa_message'  => $pesan,
                        ]);
                    }
                }
            }
            if ($status == 2) {
                $subject   = "Invoice $no_invoice has been approved by  AM Manager";
                $msg       = "Invoice $no_invoice has been approved by  AM Manager";

                // ID HO IEPS
                $id_receiver = 3;

                // $this->sendNotif($id_receiver, $subject, $msg);

                // ==============================
                // NOTIFICATION API: APPROVE / REJECT
                // Send to all user id_unit = 26
                // ==============================
                if (in_array((int)$status, [2, 3, 6])) {

                    if ((int)$status === 6) {
                        $type_code = 'rejected';
                        $subject   = "Invoice Rejected!";
                        $msg       = "Invoice #{$no_invoice} has been rejected by {$nama_user}.";
                        $waTitle   = "*INVOICE REJECTED*";
                    } else {
                        $type_code = 'approved';
                        $subject   = "Invoice Approved!";
                        $msg       = "Invoice #{$no_invoice} has been approved.";
                        $waTitle   = "*INVOICE APPROVED*";
                    }

                    // Kalau status 3 tetap generate PDF
                    if ((int)$status === 3) {
                        $this->generatePdf($id_invoice);
                    }

                    $id_invoice_encrypt = encrypt_url($id_invoice);

                    $link_destination = base_url(
                        'invoice/invoicelist/detailinvoice/' . $id_invoice_encrypt
                    );

                    // Ambil semua user id_unit = 26 dari db2
                    $targetUsers = $this->db2->table('tb_user')
                        ->select('id_user, nama_user, no_hp')
                        ->where('id_unit', 26)
                        ->get()
                        ->getResultArray();

                    $sentUsers = [];

                    foreach ($targetUsers as $userTarget) {

                        if (empty($userTarget['id_user'])) {
                            continue;
                        }

                        if (in_array($userTarget['id_user'], $sentUsers)) {
                            continue;
                        }

                        $sentUsers[] = $userTarget['id_user'];

                        $link = base_url(
                            'backoffice/fromservice/' .
                                $userTarget['id_user'] . '/' .
                                encrypt_url($link_destination)
                        );

                        $dataToken = [
                            'user_id'        => $userTarget['id_user'],
                            'approve_link'   => $link,
                            'redirect_login' => base_url(),
                            'session'        => date('Y-m-d H:i:s')
                        ];

                        $token = urlencode(base64_encode(json_encode($dataToken)));
                        $link2 = "https://service.solar-archipelago.id/verify-password?token={$token}";

                        $pesanRaw = "{$waTitle}\n\n"
                            . "Dear *" . ($userTarget['nama_user'] ?? 'User') . "*,\n\n"
                            . "{$msg}\n\n"
                            . "*Invoice:* {$no_invoice}\n"
                            . "*Project:* {$nama_project}\n\n"
                            . "Please check the detail via the link below:\n"
                            . "{$link2}\n\n";

                        $pesan = urlencode($pesanRaw);

                        $this->UserModel->sendNotificationEvent([
                            'app_code'    => 'arm',
                            'type_code'   => $type_code,
                            'recipient'   => $userTarget['id_user'],
                            'subject'     => $subject,
                            'message'     => $msg,
                            'action_link' => $link2,
                            'final_link'  => $link_destination,
                            'created_by'  => session()->get('id_user'),
                            'no_hp'       => $userTarget['no_hp'] ?? null,
                            'wa_message'  => $pesan,
                        ]);
                    }
                }
            }
            if ($status == 3) {
                $this->generatePdf($id_invoice);
                $subject   = "Invoice $no_invoice has been approved by  HO IEPS";
                $msg       = "Invoice $no_invoice has been approved by  HO IEPS";

                // ID creator
                $id_receiver = $data['invoice']['created_by'];

                // $this->sendNotif($id_receiver, $subject, $msg);

                // ==============================
                // NOTIFICATION API: APPROVE / REJECT
                // Send to all user id_unit = 26
                // ==============================
                if (in_array((int)$status, [2, 3, 6])) {

                    if ((int)$status === 6) {
                        $type_code = 'rejected';
                        $subject   = "Invoice Rejected!";
                        $msg       = "Invoice #{$no_invoice} has been rejected by {$nama_user}.";
                        $waTitle   = "*INVOICE REJECTED*";
                    } else {
                        $type_code = 'approved';
                        $subject   = "Invoice Approved!";
                        $msg       = "Invoice #{$no_invoice} has been approved.";
                        $waTitle   = "*INVOICE APPROVED*";
                    }

                    // Kalau status 3 tetap generate PDF
                    if ((int)$status === 3) {
                        $this->generatePdf($id_invoice);
                    }

                    $id_invoice_encrypt = encrypt_url($id_invoice);

                    $link_destination = base_url(
                        'invoice/invoicelist/detailinvoice/' . $id_invoice_encrypt
                    );

                    // Ambil semua user id_unit = 26 dari db2
                    $targetUsers = $this->db2->table('tb_user')
                        ->select('id_user, nama_user, no_hp')
                        ->where('id_unit', 26)
                        ->get()
                        ->getResultArray();

                    $sentUsers = [];

                    foreach ($targetUsers as $userTarget) {

                        if (empty($userTarget['id_user'])) {
                            continue;
                        }

                        if (in_array($userTarget['id_user'], $sentUsers)) {
                            continue;
                        }

                        $sentUsers[] = $userTarget['id_user'];

                        $link = base_url(
                            'backoffice/fromservice/' .
                                $userTarget['id_user'] . '/' .
                                encrypt_url($link_destination)
                        );

                        $dataToken = [
                            'user_id'        => $userTarget['id_user'],
                            'approve_link'   => $link,
                            'redirect_login' => base_url(),
                            'session'        => date('Y-m-d H:i:s')
                        ];

                        $token = urlencode(base64_encode(json_encode($dataToken)));
                        $link2 = "https://service.solar-archipelago.id/verify-password?token={$token}";

                        $pesanRaw = "{$waTitle}\n\n"
                            . "Dear *" . ($userTarget['nama_user'] ?? 'User') . "*,\n\n"
                            . "{$msg}\n\n"
                            . "*Invoice:* {$no_invoice}\n"
                            . "*Project:* {$nama_project}\n\n"
                            . "Please check the detail via the link below:\n"
                            . "{$link2}\n\n";

                        $pesan = urlencode($pesanRaw);

                        $this->UserModel->sendNotificationEvent([
                            'app_code'    => 'arm',
                            'type_code'   => $type_code,
                            'recipient'   => $userTarget['id_user'],
                            'subject'     => $subject,
                            'message'     => $msg,
                            'action_link' => $link2,
                            'final_link'  => $link_destination,
                            'created_by'  => session()->get('id_user'),
                            'no_hp'       => $userTarget['no_hp'] ?? null,
                            'wa_message'  => $pesan,
                        ]);
                    }
                }
            }

            $data_insert = [
                'id_invoice' => $id_invoice,
                'notes' => $notes,
                'type' => $type,
                'status' => ($status == 6) ? status($status) . " By $nama_user" : status($status),
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => $nama_user,
            ];

            $insert = $this->dbsmart->table('tb_milestone_invoice')->insert($data_insert);
        }

        if ($insert) {

            // update status invoice
            $this->dbsmart->table('tb_invoice')
                ->where('id_invoice', $id_invoice)
                ->update(['status' => $status]);


            $get_invoice = $this->dbsmart->table('tb_invoice')
                ->where('id_invoice', $id_invoice)
                ->get()
                ->getRowArray();

            $no_invoice = $get_invoice['no_invoice'];


            // status lain tetap
            session()->setFlashdata('messageAlert', $this->messageAlert('success', 'Submitted'));
            return redirect()->to('invoice/invoicelist/detailinvoice/' . encrypt_url($id_invoice));
        }
    }
    public function messageAlert($type, $title)
    {
        $messageAlert = "
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        Toast.fire({
            icon: '$type',
            title: '$title'
        });
        ";
        return $messageAlert;
    }
}
