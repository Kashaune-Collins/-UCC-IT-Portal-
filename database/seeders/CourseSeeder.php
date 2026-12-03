<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            [
                'code' => 'ITT101',
                'name' => 'Computer Information Systems',
                'credits' => 3,
                'prerequisites' => 'None',
                'description' => "This introductory course aimed to provide a foundation level understanding of Information Technology.\n"
                    . "The main concepts covered the identification and explanation of basic computer components, set up a basic workstation, "
                    . "conduct of basic software installation, establishment of basic network connectivity, "
                    . "the identification of compatibility issues and the prevention of basic security risks.\n"
                    . "In the practical section of the course students will get hands-on experience using office productivity tools and setup a basic workstation.",
            ],
            [
                'code' => 'ITT103',
                'name' => 'Programming Techniques',
                'credits' => 3,
                'prerequisites' => 'Computer Information Systems',
                'description' => "This course will introduce students to programming concepts. Students will learn proper programming design techniques and "
                    . "principles. The focus is on developing the logic and thought-processes required for problem solving, rather than on learning a programming language.\n"
                    . "This course assumes no prior knowledge of programming; however successful students will be those with an aptitude for problem-solving.\n"
                    . "Programming Techniques serves as the foundation course for all other programming courses in the programme.",
            ],
            [
                'code' => 'ITT200',
                'name' => 'Object Oriented Programming using C++',
                'credits' => 3,
                'prerequisites' => 'Programming Techniques',
                'description' => "This course aims to broaden the student's knowledge of concepts and features of an object-oriented programming language.\n"
                    . "Students will be required to use these concepts to design solutions for real world problems.",
            ],
            [
                'code' => 'ITT300',
                'name' => 'Discrete Mathematics II',
                'credits' => 3,
                'prerequisites' => 'Discrete Mathematics I',
                'description' => "This course builds on the fundamentals of discrete mathematics covered in Discrete Structures I.\n"
                    . "The main focus will be on developing a sound theoretical foundation for further work in computer science and information science.\n"
                    . "The topics covered in this course will not be exhaustive to discrete structures but will provide the basis for "
                    . "pursuing other advanced courses in discrete structures and mathematics.",
            ],
            [
                'code' => 'ITT304',
                'name' => 'Database Management Systems II',
                'credits' => 3,
                'prerequisites' => 'Database Management Systems I',
                'description' => "This course is aimed at providing upper level undergraduate students with intermediate to "
                    . "advanced concepts in data modelling design and database administration.\n"
                    . "The course explores the variety of options available in database development and administration for "
                    . "current and future use on particular software platform technologies.",
            ],
            [
                'code' => 'ITT308',
                'name' => 'Internet Authoring II',
                'credits' => 3,
                'prerequisites' => 'Internet Authoring I',
                'description' => "This course continues from Internet Authoring I, covering some of the same topics in more depth.\n"
                    . "This course includes coverage of topics in networking technologies for the web, web "
                    . "UI design and site design, client-server architecture and client-side and server-side programming.\n"
                    . "It covers relevant topics in ecommerce, web security, and engineering concepts such as the three-tier architecture and frameworks for the web.\n"
                    . "It provides an introduction to mobile web issues and web multimedia.",
            ],
            [
                'code' => 'ITT309',
                'name' => 'Computer Security',
                'credits' => 3,
                'prerequisites' => 'Data Communication & Network II',
                'description' => "This course is designed to provide an understanding of computer security and "
                    . "prepare students for the CompTIA Security+ exam.\n"
                    . "The course covers material related to general computer security concepts, communications security, infrastructure "
                    . "security, basics of cryptography and operational/organizational security.\n"
                    . "Students gain knowledge in basic cryptography, fundamentals of computer and network "
                    . "security, risks faced by computers and networks, security mechanisms, operating "
                    . "system security and secure systems design principles.",
            ],
            [
                'code' => 'ITT323',
                'name' => 'IT Capstone Project II',
                'credits' => 3,
                'prerequisites' => 'IT Capstone Project I',
                'description' => "A supervised group assignment in the development of information technology infrastructure for an organization.\n"
                    . "Students select an organization whose IT needs are not well-addressed, and design a completely "
                    . "integrated system including IT administration structure, hardware, software, and technology needs.",
            ],
            [
                'code' => 'ITT401',
                'name' => 'Intelligent Systems',
                'credits' => 3,
                'prerequisites' => 'Discrete Mathematics II',
                'description' => "The course focuses on the basic concepts and methods in artificial \"societies\" and complex systems.\n"
                    . "It will concentrate on artificial intelligence, cognitive science, and the social context of intelligent systems.\n"
                    . "It will provide an understanding of the application of intelligent systems in the industry and organization.\n"
                    . "In particular, it will focus on how these systems may be used to assist in the "
                    . "decision-making process within the organization.",
            ],
            [
                'code' => 'ITT405',
                'name' => 'Human Computer Interaction & Interface Design',
                'credits' => 3,
                'prerequisites' => 'Introduction to Psychology, Systems Analysis & Designs I',
                'description' => "This course provides an introduction to the field of human-computer interaction (HCI), an "
                    . "interdisciplinary field that integrates cognitive psychology, design, computer science and others.\n"
                    . "Examining the human factors associated with information systems provides the students with knowledge to understand "
                    . "what influences usability and acceptance of Information Systems (IS). This course will examine human performance, components of "
                    . "technology, methods and techniques used in design and evaluation of IS.\n"
                    . "Societal impacts of HCI such as accessibility will also be discussed.\n"
                    . "User-centered design methods will be introduced and evaluated.\n"
                    . "This course will also introduce students to the contemporary technologies used in empirical evaluation methods.",
            ],
        ];

        foreach ($courses as $course) {
            Course::updateOrCreate(
                ['code' => $course['code']],
                $course
            );
        }
    }
}
