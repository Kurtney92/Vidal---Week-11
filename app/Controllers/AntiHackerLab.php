<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class AntiHackerLab extends ResourceController
{
    public function index()
    {
        return view('antihacker_lab_form');
    }

    public function submit()
    {
        $userInput = $this->request->getPost('user_input');

        $data = [
            'user_input' => $userInput,
        ];

        return view('antihacker_lab_result', $data);
    }
}
