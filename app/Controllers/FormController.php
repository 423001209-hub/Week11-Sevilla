<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class FormController extends Controller
{
    public function index()
    {
        helper('form');
        return view('form_view');
    }

    public function submit()
    {
        helper('form');

        $data['user_input'] = $this->request->getPost('username');

        return view('result_view', $data);
    }
}