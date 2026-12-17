<?php

namespace App\Controllers;

use App\Models\CalendarModel;

class Calendar extends BaseController
{
    protected $calendarModel;

    public function __construct()
    {
        $this->calendarModel = new CalendarModel();
    }

    public function index(): string
    {
        $data['title'] = 'Calendar';
        $data['side_title'] = 'Calendar';
        $data['role_app'] = session()->get('role_app');
        $data['events'] = $this->calendarModel->getHrEvents();
        $data['storeUrl'] = base_url('Calendar/store');
        $data['updateUrl'] = base_url('Calendar/update');
        $data['deleteUrl'] = base_url('Calendar/delete');

        return view('calendar/index', $data);
    }

    public function store()
    {
        if (!$this->request->is('post')) {
            return $this->response->setStatusCode(405);
        }

        if (!$this->validate([
            'event_date' => 'required|valid_date[Y-m-d]',
            'title'      => 'required|max_length[200]',
            'notes'      => 'permit_empty|max_length[10000]',
        ])) {
            session()->setFlashdata('messageAlert', $this->messageAlert('error', 'Please check the event details'));
            return redirect()->back()->withInput();
        }

        $saved = $this->calendarModel->createHrEvent([
            'date'    => $this->request->getPost('event_date'),
            'title'   => trim((string) $this->request->getPost('title')),
            'content' => (string) $this->request->getPost('notes'),
            'created_by' => (string) (session()->get('id_user') ?? ''),
        ]);

        session()->setFlashdata(
            'messageAlert',
            $this->messageAlert($saved ? 'success' : 'error', $saved ? 'Event created' : 'Could not create event')
        );

        return redirect()->back()->withInput();
    }

    public function update()
    {
        if (!$this->request->is('post')) {
            return $this->response->setStatusCode(405);
        }

        $id = filter_var($this->request->getPost('event_id'), FILTER_VALIDATE_INT);
        if (!$id || !$this->validate([
            'event_date' => 'required|valid_date[Y-m-d]',
            'title'      => 'required|max_length[200]',
            'notes'      => 'permit_empty|max_length[10000]',
        ])) {
            session()->setFlashdata('messageAlert', $this->messageAlert('error', 'Please check the event details'));
            return redirect()->back()->withInput();
        }

        $saved = $this->calendarModel->updateHrEvent($id, [
            'date'    => $this->request->getPost('event_date'),
            'title'   => trim((string) $this->request->getPost('title')),
            'content' => (string) $this->request->getPost('notes'),
        ]);

        session()->setFlashdata(
            'messageAlert',
            $this->messageAlert($saved ? 'success' : 'error', $saved ? 'Event updated' : 'Could not update event')
        );

        return redirect()->back()->withInput();
    }

    public function delete()
    {
        if (!$this->request->is('post')) {
            return $this->response->setStatusCode(405);
        }

        $id = filter_var($this->request->getPost('event_id'), FILTER_VALIDATE_INT);
        $deleted = $id ? $this->calendarModel->deleteHrEvent($id) : false;

        session()->setFlashdata(
            'messageAlert',
            $this->messageAlert($deleted ? 'success' : 'error', $deleted ? 'Event deleted' : 'Could not delete event')
        );

        return redirect()->back();
    }

    public function messageAlert($type, $title)
    {
        $type = json_encode($type, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
        $title = json_encode($title, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);

        return "Swal.mixin({toast:true,position:'top-end',showConfirmButton:false,timer:2500,timerProgressBar:true}).fire({icon:$type,title:$title});";
    }
}
