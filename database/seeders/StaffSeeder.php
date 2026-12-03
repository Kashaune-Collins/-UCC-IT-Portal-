<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $facultyMembers = [
            [
                'name' => 'Otis Osbourne',
                'role' => 'Head of Department (IT)',
                'phone' => '+1 876 906-3000',
                'cellphone' => '+1 876 218-2935',
                'email' => 'ithod@ucc.edu.jm',
                'photo' => 'https://pbs.twimg.com/profile_images/1389979286854115329/p8KFeFpb_400x400.jpg',
            ],
            [
                'name' => 'Natalie Rose',
                'role' => 'IT Faculty',
                'phone' => '+1 876 906-3000',
                'email' => 'itfaculty@ucc.edu.jm',
                'photo' => 'https://jamaica-gleaner.com/sites/default/files/styles/jg_article_image/public/media/article_images/2018/11/22/NatalieRoseA20181120LR.jpg?itok=40nQ29hP',
            ],
            [
                'name' => 'Neil Williams',
                'role' => 'IT Lecturer',
                'phone' => '+1 876 906-3000',
                'email' => 'itlecturer@ucc.edu.jm',
                'photo' => 'https://img1.wsimg.com/isteam/ip/fde9f60c-773a-4e67-acd2-19344071b213/Neil%20Williams.jpg/:/rs=w:365,h:365,cg:true,m/cr=w:365,h:365',
            ],
            [
                'name' => 'Dr. Sajjad Rizvi',
                'role' => 'Faculty',
                'phone' => '+1 923102266566',
                'email' => 'srizvi@faculty.ucc.edu.jm',
                'photo' => 'https://d2cax41o7ahm5l.cloudfront.net/mi/ocm/appliedphysics-mathematics-dr-syed-sajjad-hussain-rizvi-450678932.jpg',
            ],
            [
                'name' => 'Henry Osborne',
                'role' => 'IT Faculty',
                'phone' => '+1 876 906-3000',
                'email' => 'hosbourne@ucc.edu.jm',
                'photo' => 'https://pbs.twimg.com/profile_images/1277350205873061888/e372ox-5_400x400.jpg',
            ],
        ];

        foreach ($facultyMembers as $member) {
            Staff::updateOrCreate(
                ['email' => $member['email']],
                $member
            );
        }
    }
}
