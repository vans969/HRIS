<?php

namespace App\Controllers;

use App\Models\AssignmentLetterModel;

class AssignmentLetter extends BaseController
{
    protected $AssignmentLetterModel;

    public function __construct()
    {
        $this->AssignmentLetterModel = new AssignmentLetterModel();
    }

    public function index()
    {
        $data['title'] = 'Assignment Letter';
        $data['side_title'] = 'Assignment Letter';
        $data['role_app'] = session()->get('role_app');

        $data['requests'] = $this->AssignmentLetterModel->getListAssignment(false);

        $data['history'] = $this->AssignmentLetterModel->getListAssignment(true);

        return view('assignment_letter/index', $data);
    }
    public function createAssignment()
    {
        helper('form');
        $data['title'] = 'Create Assignment Letter';
        $data['side_title'] = 'Assignment Letter';
        $data['role_app'] = session()->get('role_app');
        $data['employees'] = $this->AssignmentLetterModel->getActiveEmployees();
        $data['current_employee_id'] = (int) session()->get('id_user');
        $data['projects'] = $this->AssignmentLetterModel->getProjects();

        return view('assignment_letter/create_assignment', $data);
    }

    public function store()
    {
        if (!$this->request->is('post')) {
            return redirect()->to(base_url('AssignmentLetter/createAssignment'));
        }

        // 1. Validasi data form dan PDF (maksimal 10 MB).
        $rules = [
            'employee' => 'required|is_natural_no_zero',
            'purpose' => 'required|max_length[255]',
            'id_project' => 'required|is_natural_no_zero',
            'description' => 'required',
            'departure_date' => 'required|valid_date[Y-m-d]',
            'return_date' => 'required|valid_date[Y-m-d]',
            'transportation_mode' => 'required|max_length[100]',
            'itinerary' => 'uploaded[itinerary]|max_size[itinerary,10240]|mime_in[itinerary,application/pdf]|ext_in[itinerary,pdf]',
        ];
        if (!$this->validate($rules)) {
            session()->setFlashdata('errors', $this->validator->getErrors());
            session()->setFlashdata('messageAlert', $this->messageAlert('error', 'Please check the assignment details'));
            return redirect()->to(base_url('AssignmentLetter/createAssignment'))->withInput();
        }

        $departureDate = $this->request->getPost('departure_date');
        $returnDate = $this->request->getPost('return_date');
        if ($returnDate < $departureDate) {
            session()->setFlashdata('messageAlert', $this->messageAlert('error', 'Return date must be on or after departure date'));
            return redirect()->to(base_url('AssignmentLetter/createAssignment'))->withInput();
        }

        $createdBy = (int) session()->get('id_user');
        if (!$createdBy) {
            return redirect()->to(base_url('Backoffice'));
        }

        // 2. Upload PDF ke folder writable. Nama file dibuat unik oleh CodeIgniter.
        $file = $this->request->getFile('itinerary');
        $uploadPath = WRITEPATH . 'uploads/assignment_letters/';
        $fileName = time() . '_' . $file->getRandomName();
        $originalName = basename(str_replace('\\', '/', $file->getClientName()));

        if (!is_dir($uploadPath) && !mkdir($uploadPath, 0750, true)) {
            session()->setFlashdata('messageAlert', $this->messageAlert('error', 'Could not prepare upload folder'));
            return redirect()->to(base_url('AssignmentLetter/createAssignment'))->withInput();
        }

        try {
            $file->move($uploadPath, $fileName);
        } catch (\Throwable $error) {
            log_message('error', 'Assignment PDF upload failed: ' . $error->getMessage());
            session()->setFlashdata('messageAlert', $this->messageAlert('error', 'Could not upload itinerary'));
            return redirect()->to(base_url('AssignmentLetter/createAssignment'))->withInput();
        }

        // 3. Siapkan data utama. Division, status 0, dan milestone ditentukan di model.
        $dataAssignment = [
            'employee' => $createdBy,
            'purpose' => trim((string) $this->request->getPost('purpose')),
            'id_project' => $this->request->getPost('id_project'),
            'description' => $this->request->getPost('description'),
            'itinerary' => 'assignment_letters/' . $fileName,
            'itinerary_name' => substr($originalName, 0, 255),
            'departure_date' => $departureDate,
            'return_date' => $returnDate,
            'transportation_mode' => trim((string) $this->request->getPost('transportation_mode')),
        ];
        $participants = $this->request->getPost('additional_participants');
        $participants = is_array($participants) ? $participants : [];

        // 4. Model menyimpan surat, peserta tambahan, dan milestone dalam satu transaksi.
        $idAssignment = $this->AssignmentLetterModel->createAssignmentLetter($dataAssignment, $participants, $createdBy);

        if (!$idAssignment) {
            unlink($uploadPath . $fileName);
            session()->setFlashdata('messageAlert', $this->messageAlert('error', 'Could not create assignment letter'));
            return redirect()->to(base_url('AssignmentLetter/createAssignment'))->withInput();
        }

        session()->setFlashdata('messageAlert', $this->messageAlert('success', 'Assignment letter submitted'));
        return redirect()->to(base_url('AssignmentLetter'));
    }

    public function detail()
    {
        $idAssignment = (int) $this->request->getGet('id');
        $assignment = $idAssignment
            ? $this->AssignmentLetterModel->getDetailAssignment($idAssignment)
            : null;

        if (!$assignment) {
            session()->setFlashdata('messageAlert', $this->messageAlert('error', 'Assignment letter not found'));
            return redirect()->to(base_url('AssignmentLetter'));
        }

        $data['title'] = 'Detail Assignment Letter';
        $data['side_title'] = 'Assignment Letter';
        $data['role_app'] = session()->get('role_app');
        $data['assignment'] = $assignment;

        // Tambahan untuk menampilkan tombol Edit
        $data['canEditAssignment'] = (bool) $this->AssignmentLetterModel
            ->getEditableAssignment(
                $idAssignment,
                (int) session()->get('id_user')
            );

        return view('assignment_letter/detail', $data);
    }

    public function processApproval()
    {
        if (!$this->request->is('post')) {
            return redirect()->to(base_url('AssignmentLetter'));
        }

        $idAssignment = (int) $this->request->getPost('id_assignment');
        $actorId = (int) session()->get('id_user');
        $action = (string) $this->request->getPost('action');
        $reason = trim((string) $this->request->getPost('rejected_note'));
        $success = $this->AssignmentLetterModel->processApproval($idAssignment, $actorId, $action, $reason);
        session()->setFlashdata('messageAlert', $this->messageAlert(
            $success ? 'success' : 'error',
            $success ? 'Assignment letter updated' : 'Action unavailable or invalid'
        ));
        return redirect()->to(base_url('AssignmentLetter/detail?id=' . $idAssignment));
    }

    public function downloadItinerary($idAssignment = null)
    {
        $assignment = $idAssignment ? $this->AssignmentLetterModel->getAssignmentDetail((int) $idAssignment) : null;
        $filePath = $assignment ? WRITEPATH . 'uploads/assignment_letters/' . basename((string) $assignment['itinerary']) : '';

        if (!$assignment || !$assignment['itinerary'] || !is_file($filePath)) {
            session()->setFlashdata('messageAlert', $this->messageAlert('error', 'Itinerary file not found'));
            return redirect()->to(base_url('AssignmentLetter'));
        }

        return $this->response->download($filePath, null)
            ->setFileName($assignment['itinerary_name'] ?: 'itinerary.pdf');
    }

    public function exportPdf($idAssignment = null)
    {
        if (!(int) session()->get('id_user')) {
            return redirect()->to(base_url('Backoffice'));
        }

        $letter = $idAssignment
            ? $this->AssignmentLetterModel->getPdfAssignment((int) $idAssignment)
            : null;
        if (!$letter) {
            return $this->response->setStatusCode(404)->setBody('Assignment Letter is not available.');
        }

        $headerImage = base64_encode(file_get_contents(FCPATH . 'public/assets/images/sesna_header.png'));
        $footerImage = base64_encode(file_get_contents(FCPATH . 'public/assets/images/sesna_footer.png'));
        $pdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8', 'format' => 'A4',
            'margin_left' => 22, 'margin_right' => 22,
            'margin_top' => 37, 'margin_bottom' => 35,
            'margin_header' => 5, 'margin_footer' => 5,
        ]);
        $pdf->SetHTMLHeader('<img src="data:image/png;base64,' . $headerImage . '" style="width:100%;">');
        $pdf->SetHTMLFooter('<img src="data:image/png;base64,' . $footerImage . '" style="width:100%;">');
        $pdf->WriteHTML(view('assignment_letter/pdf/letter', ['letter' => $letter]));

        $itinerary = WRITEPATH . 'uploads/assignment_letters/' . basename((string) $letter['itinerary']);
        if (!empty($letter['itinerary']) && is_file($itinerary)) {
            try {
                $pageCount = $pdf->SetSourceFile($itinerary);
                for ($page = 1; $page <= $pageCount; $page++) {
                    $template = $pdf->ImportPage($page);
                    $size = $pdf->getTemplateSize($template);
                    $scale = min(166 / $size['width'], 225 / $size['height']);
                    $width = $size['width'] * $scale;
                    $height = $size['height'] * $scale;
                    $pdf->AddPage();
                    $pdf->UseTemplate($template, 22 + (166 - $width) / 2, 37 + (225 - $height) / 2, $width, $height);
                }
            } catch (\Throwable $error) {
                log_message('error', 'Assignment itinerary append failed: ' . $error->getMessage());
            }
        }

        $names = array_column($letter['people'], 'nama_user');
        $number = explode('/', (string) $letter['assignment_letter_id'])[0];
        $filename = 'ST No. ' . preg_replace('/[^0-9]/', '', $number)
            . ' - ' . preg_replace('/[^A-Za-z0-9._ &-]/', '', implode(' & ', $names)) . '.pdf';
        return $this->response
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'private, no-store')
            ->setBody($pdf->Output('', 'S'));
    }


    public function previewItinerary($idAssignment = null)
    {
        if (!session()->get('id_user')) {
            return $this->response->setStatusCode(401);
        }

        $assignment = $idAssignment
            ? $this->AssignmentLetterModel->getAssignmentDetail((int) $idAssignment)
            : null;

        if (!$assignment || empty($assignment['itinerary'])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $filePath = WRITEPATH . 'uploads/assignment_letters/'
            . basename((string) $assignment['itinerary']);

        if (!is_file($filePath) || !is_readable($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $content = file_get_contents($filePath);

        if ($content === false) {
            return $this->response->setStatusCode(500);
        }

        return $this->response
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'inline')
            ->setHeader('Cache-Control', 'private, no-store')
            ->setBody($content);
    }


    public function editAssignment($idAssignment = null)
    {
        helper('form');

        $idAssignment = (int) $idAssignment;
        $actorId = (int) session()->get('id_user');

        if (!$actorId) {
            return redirect()->to(base_url('Backoffice'));
        }

        $assignment = $this->AssignmentLetterModel
            ->getEditableAssignment($idAssignment, $actorId);

        if (!$assignment) {
            session()->setFlashdata('messageAlert', $this->messageAlert('error', 'You cannot edit this assignment letter'));
            return redirect()->to(base_url('AssignmentLetter/detail?id=' . $idAssignment));
        }

        $data['title'] = 'Edit Assignment Letter';
        $data['side_title'] = 'Assignment Letter';
        $data['role_app'] = session()->get('role_app');
        $data['employees'] = $this->AssignmentLetterModel->getActiveEmployees();
        $data['projects'] = $this->AssignmentLetterModel->getProjects();
        $data['editAssignment'] = $assignment;

        return view('assignment_letter/create_assignment', $data);
    }

    public function updateAssignment($idAssignment = null)
    {
        if (!$this->request->is('post')) {
            return redirect()->to(base_url('AssignmentLetter'));
        }

        $idAssignment = (int) $idAssignment;
        $actorId = (int) session()->get('id_user');

        if (!$actorId) {
            return redirect()->to(base_url('Backoffice'));
        }

        $assignment = $this->AssignmentLetterModel
            ->getEditableAssignment($idAssignment, $actorId);

        if (!$assignment) {
            session()->setFlashdata('messageAlert', $this->messageAlert('error', 'You cannot edit this assignment letter'));
            return redirect()->to(base_url('AssignmentLetter/detail?id=' . $idAssignment));
        }

        $editUrl = base_url('AssignmentLetter/editAssignment/' . $idAssignment);
        $detailUrl = base_url('AssignmentLetter/detail?id=' . $idAssignment);

        $file = $this->request->getFile('itinerary');
        $hasNewFile = $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;

        $rules = [
            'employee' => 'required|is_natural_no_zero',
            'purpose' => 'required|max_length[255]',
            'id_project' => 'required|is_natural_no_zero',
            'description' => 'required',
            'departure_date' => 'required|valid_date[Y-m-d]',
            'return_date' => 'required|valid_date[Y-m-d]',
            'transportation_mode' => 'required|max_length[100]',
        ];

        // PDF wajib saat tidak ada file lama; jika ada, upload pengganti opsional.
        if ($hasNewFile || empty($assignment['itinerary'])) {
            $rules['itinerary'] = 'uploaded[itinerary]|max_size[itinerary,10240]|mime_in[itinerary,application/pdf]|ext_in[itinerary,pdf]';
        }

        if (!$this->validate($rules)) {
            session()->setFlashdata('errors', $this->validator->getErrors());
            session()->setFlashdata('messageAlert', $this->messageAlert('error', 'Please check the assignment details'));
            return redirect()->to($editUrl)->withInput();
        }

        $departureDate = $this->request->getPost('departure_date');
        $returnDate = $this->request->getPost('return_date');

        if ($returnDate < $departureDate) {
            session()->setFlashdata('messageAlert', $this->messageAlert('error', 'Return date must be on or after departure date'));
            return redirect()->to($editUrl)->withInput();
        }

        $dataAssignment = [
            'employee' => $this->request->getPost('employee'),
            'purpose' => trim((string) $this->request->getPost('purpose')),
            'id_project' => $this->request->getPost('id_project'),
            'description' => $this->request->getPost('description'),
            'departure_date' => $departureDate,
            'return_date' => $returnDate,
            'transportation_mode' => trim((string) $this->request->getPost('transportation_mode')),
        ];

        $participants = $this->request->getPost('additional_participants');
        if ($participants !== null && !is_array($participants)) {
            session()->setFlashdata('messageAlert', $this->messageAlert('error', 'Invalid additional participants'));
            return redirect()->to($editUrl)->withInput();
        }
        $participants = $participants ?? [];

        $uploadPath = WRITEPATH . 'uploads/assignment_letters/';
        $newFilePath = null;

        if ($hasNewFile) {
            if (!is_dir($uploadPath) && !mkdir($uploadPath, 0750, true) && !is_dir($uploadPath)) {
                session()->setFlashdata('messageAlert', $this->messageAlert('error', 'Could not prepare upload folder'));
                return redirect()->to($editUrl)->withInput();
            }

            $fileName = time() . '_' . $file->getRandomName();
            $originalName = basename(str_replace('\\', '/', $file->getClientName()));

            try {
                $file->move($uploadPath, $fileName);
                $newFilePath = $uploadPath . $fileName;
                $dataAssignment['itinerary'] = 'assignment_letters/' . $fileName;
                $dataAssignment['itinerary_name'] = substr($originalName, 0, 255);
            } catch (\Throwable $error) {
                log_message('error', 'Assignment PDF replacement failed: ' . $error->getMessage());
                session()->setFlashdata('messageAlert', $this->messageAlert('error', 'Could not upload replacement itinerary'));
                return redirect()->to($editUrl)->withInput();
            }
        }

        // Transaksi model: row lock, validasi pemilik/status, update data dan peserta.
        // Model mengembalikan path PDF lama yang benar-benar tergantikan.
        $result = $this->AssignmentLetterModel
            ->updateAssignmentLetter($idAssignment, $dataAssignment, $participants, $actorId);

        if ($result === null) {
            // Update gagal: PDF baru dibersihkan, PDF lama tidak disentuh.
            if ($newFilePath && is_file($newFilePath) && !unlink($newFilePath)) {
                log_message('error', 'Could not remove unused replacement itinerary: ' . $newFilePath);
            }

            session()->setFlashdata('messageAlert', $this->messageAlert('error', 'Could not update assignment letter'));
            return redirect()->to($editUrl)->withInput();
        }

        // Update berhasil: baru hapus PDF lama jika ada penggantian.
        if ($newFilePath && !empty($result['old_itinerary'])) {
            $oldRelative = (string) $result['old_itinerary'];
            $oldName = basename($oldRelative);
            $oldFilePath = $uploadPath . $oldName;

            if (
                $oldRelative === 'assignment_letters/' . $oldName
                && $oldFilePath !== $newFilePath
                && is_file($oldFilePath)
            ) {
                if (!unlink($oldFilePath)) {
                    log_message('error', 'Could not remove replaced itinerary: ' . $oldFilePath);
                }
            }
        }

        session()->setFlashdata('messageAlert', $this->messageAlert('success', 'Assignment letter updated'));
        return redirect()->to($detailUrl);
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
