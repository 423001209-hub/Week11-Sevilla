<?php
namespace App\Controllers;

class XssTest extends BaseController
{
    public function index()
    {
        return view('xss_test');
    }

    public function submit()
    {
        $input = $this->request->getPost('user_input');
        return view('xss_test', ['result' => $input]);
    }
}