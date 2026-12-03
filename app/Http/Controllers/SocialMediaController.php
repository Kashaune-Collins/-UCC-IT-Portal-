<?php

namespace App\Http\Controllers;

class SocialMediaController extends Controller
{
    public const HOD_EMAIL_ADDRESS = 'ithod@ucc.edu.jm';

    public function index()
    {
        $socialLinks = [
    [
        'name' => 'Facebook',
        'handle' => '@uccjamaica',
        'url' => 'https://www.facebook.com/uccjamaica',
        'badge' => 'FB',
        'icon' => 'ic_facebook.png',
    ],
    [
        'name' => 'Twitter / X',
        'handle' => '@UCCjamaica',
        'url' => 'https://twitter.com/UCCjamaica',
        'badge' => 'X',
        'icon' => 'ic_twitter.png',
    ],
    [
        'name' => 'Instagram',
        'handle' => '@uccjamaica',
        'url' => 'https://www.instagram.com/uccjamaica',
        'badge' => 'IG',
        'icon' => 'ic_instagram.png',
    ],
];
        return view('social.index', [
            'socialLinks' => $socialLinks,
            'hodEmail' => self::HOD_EMAIL_ADDRESS,
        ]);
    }
}