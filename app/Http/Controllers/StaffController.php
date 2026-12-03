<?php

namespace App\Http\Controllers;

use App\Models\Staff;

class StaffController extends Controller
{
    public const HOD_EMAIL_ADDRESS = 'ithod@ucc.edu.jm';

    public function index()
    {
        $staff = Staff::orderBy('id')->get();

        return view('staff.index', [
            'staff' => $staff,
            'hodEmail' => self::HOD_EMAIL_ADDRESS,
        ]);
    }
}