<?php

namespace App\Http\Controllers;

class AdmissionsController extends Controller
{
    public const HOD_EMAIL_ADDRESS = 'ithod@ucc.edu.jm';

    public function index()
    {
        return view('admissions.index', [
            'hodEmail' => self::HOD_EMAIL_ADDRESS,
        ]);
    }
}