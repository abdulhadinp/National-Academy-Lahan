<?php

namespace App\Data;

use Illuminate\Support\Collection;

class SchoolData
{
    /**
     * @return Collection<int, object>
     */
    public static function achievers(): Collection
    {
        return collect([
            (object) [
                'id' => 1,
                'code' => 'ach-1',
                'name' => 'Anjali Chaudhary',
                'achievement_title' => 'MBBS Full Scholarship, IOM Maharajgunj',
                'institution' => 'Institute of Medicine (TU), Kathmandu',
                'category' => 'MBBS & Medical',
                'batch_year' => '2080 BS',
                'score_or_rank' => 'CEE Rank #18',
                'quote' => 'The daily biology lab mentorship and weekly entrance drills at National Academy gave me the confidence to compete nationally from Lahan.',
                'photo_path' => 'images/achiever_female_scholar_1796636925347.jpg',
                'photo_url' => asset('images/achiever_female_scholar_1796636925347.jpg'),
                'featured_on_home' => true,
            ],
            (object) [
                'id' => 2,
                'code' => 'ach-2',
                'name' => 'Rohan Yadav',
                'achievement_title' => 'IOE Pulchowk Engineering Rank #12',
                'institution' => 'Pulchowk Campus, Tribhuvan University',
                'category' => 'Engineering & IT',
                'batch_year' => '2080 BS',
                'score_or_rank' => 'IOE Rank #12',
                'quote' => 'Our Physics and Mathematics faculty never rushed conceptual clarity. Solving Olympiad-level problem sets in Class 11–12 made Pulchowk possible.',
                'photo_path' => 'images/achiever_male_engineer_1796636925058.jpg',
                'photo_url' => asset('images/achiever_male_engineer_1796636925058.jpg'),
                'featured_on_home' => true,
            ],
            (object) [
                'id' => 3,
                'code' => 'ach-3',
                'name' => 'Sita Mahato',
                'achievement_title' => 'Siraha District Topper, SEE 3.95 GPA',
                'institution' => 'National Academy +2 Science Scholar',
                'category' => 'SEE & +2 Toppers',
                'batch_year' => '2081 BS',
                'score_or_rank' => '3.95 GPA',
                'quote' => 'Structured revision schedules, personal feedback on every mock paper, and a calm library environment helped me achieve my highest potential.',
                'photo_path' => null,
                'photo_url' => null,
                'featured_on_home' => true,
            ],
            (object) [
                'id' => 4,
                'code' => 'ach-4',
                'name' => 'Bibek Kumar Sah',
                'achievement_title' => 'MBBS Government Scholarship, BPKIHS',
                'institution' => 'B.P. Koirala Institute of Health Sciences, Dharan',
                'category' => 'MBBS & Medical',
                'batch_year' => '2079 BS',
                'score_or_rank' => 'CEE Merit Scholar',
                'quote' => 'From Grade 4 through +2 Science, my teachers nurtured disciplined curiosity. Practical chemistry labs here rival Kathmandu colleges.',
                'photo_path' => null,
                'photo_url' => null,
                'featured_on_home' => false,
            ],
            (object) [
                'id' => 5,
                'code' => 'ach-5',
                'name' => 'Priya Mandal',
                'achievement_title' => 'NEB +2 Management Provincial Topper',
                'institution' => 'Chartered Accountancy (ICAN) Merit Track',
                'category' => 'SEE & +2 Toppers',
                'batch_year' => '2081 BS',
                'score_or_rank' => '3.92 GPA',
                'quote' => 'Case-study workshops in Accountancy and Business Economics prepared me not just for board exams, but for real financial analysis.',
                'photo_path' => null,
                'photo_url' => null,
                'featured_on_home' => false,
            ],
            (object) [
                'id' => 6,
                'code' => 'ach-6',
                'name' => 'Aarav Thakur',
                'achievement_title' => 'B.E. Computer Engineering Merit Scholarship',
                'institution' => 'Kathmandu University, Dhulikhel',
                'category' => 'Engineering & IT',
                'batch_year' => '2080 BS',
                'score_or_rank' => 'KU Merit #09',
                'quote' => 'Building robotics prototypes and coding in our digital computer lab sparked my passion for systems engineering early in Grade 10.',
                'photo_path' => null,
                'photo_url' => null,
                'featured_on_home' => false,
            ],
        ]);
    }

    /**
     * @return Collection<int, object>
     */
    public static function notices(): Collection
    {
        return collect([
            (object) [
                'id' => 1,
                'code' => 'not-1',
                'title' => 'Admissions Open for Nursery to Class 11 (Science, Management & Humanities) | 2082/83',
                'category' => 'Admissions',
                'published_date_bs' => 'Chaitra 18, 2081',
                'published_date_ad' => 'March 31, 2025',
                'summary' => 'Online and campus admission forms are now open for academic session 2082/83. Merit Scholarship Entrance Exam is scheduled for Baisakh 12, 2082.',
                'body' => 'National Academy, Lahan invites applications for the upcoming academic session 2082/83 across Pre-Primary (Nursery–UKG), Basic & Secondary (Grades 1–9), and Senior Secondary (+2 Science, Management & Humanities). Up to 100% tuition scholarships are available based on SEE GPA and the National Academy Entrance Examination. Parents may complete the Online Admission Form or contact the Lahan-5 Admissions Desk between 7:00 AM and 4:00 PM (Sun–Fri).',
                'pinned_to_ticker' => true,
                'attachment_label' => 'Admission-Prospectus-2082.pdf',
            ],
            (object) [
                'id' => 2,
                'code' => 'not-2',
                'title' => 'Scholarship Entrance Examination Schedule for Class 11 (+2 Science & Management)',
                'category' => 'Scholarships',
                'published_date_bs' => 'Chaitra 24, 2081',
                'published_date_ad' => 'April 06, 2025',
                'summary' => 'Merit scholarship entrance test for incoming Grade 11 scholars will be conducted in two shifts at Block A Examination Hall.',
                'body' => 'All registered applicants for Class 11 (+2 Science, Management & Humanities) are notified that the Scholarship & Placement Entrance Test will be held on Baisakh 12, 2082. Shift I (Science): 8:00 AM – 10:00 AM; Shift II (Management & Humanities): 11:00 AM – 1:00 PM. Students must bring their printed Online Application Reference Slip and SEE Admit Card / Grade Sheet.',
                'pinned_to_ticker' => true,
                'attachment_label' => 'Entrance-Exam-Guidelines-2082.pdf',
            ],
            (object) [
                'id' => 3,
                'code' => 'not-3',
                'title' => 'Final Terminal Examination Result Distribution & Parent–Teacher Conference',
                'category' => 'Examinations',
                'published_date_bs' => 'Chaitra 14, 2081',
                'published_date_ad' => 'March 27, 2025',
                'summary' => 'Annual progress reports for Nursery through Grade 9 will be distributed alongside one-on-one faculty academic consultations.',
                'body' => 'Parents and guardians of students from Nursery to Grade 9 are cordially invited to attend the Annual Result Distribution and Parent–Teacher Academic Review on Chaitra 28, 2081 from 8:00 AM to 1:30 PM at respective classroom blocks. Academic counselors will also be available to discuss Grade 9 subject electives and bridge courses.',
                'pinned_to_ticker' => false,
                'attachment_label' => 'Annual-Result-Schedule-2081.pdf',
            ],
            (object) [
                'id' => 4,
                'code' => 'not-4',
                'title' => 'Siraha Inter-School Science Exhibition & Robotics Showcase 2082',
                'category' => 'Events',
                'published_date_bs' => 'Falgun 22, 2081',
                'published_date_ad' => 'March 06, 2025',
                'summary' => 'National Academy students secured 1st Prize in Sustainable Irrigation Automation and Applied Physics at the Siraha District Expo.',
                'body' => 'We are proud to announce that our Secondary and +2 Science innovation teams won First Place overall at the Siraha Inter-School Science & Robotics Showcase hosted in Lahan. Demonstrations will remain open to visiting parents in the Senior Physics & Robotics Wing every Friday afternoon.',
                'pinned_to_ticker' => false,
                'attachment_label' => 'Science-Expo-Winners-2081.pdf',
            ],
            (object) [
                'id' => 5,
                'code' => 'not-5',
                'title' => 'Revised Summer School Bus Route Timings (Lahan, Golbazar & Dhangadhimai)',
                'category' => 'Events',
                'published_date_bs' => 'Falgun 10, 2081',
                'published_date_ad' => 'February 22, 2025',
                'summary' => 'Updated morning pickup schedules effective from Baisakh 2, 2082 across all five municipal transport corridors.',
                'body' => 'To ensure punctual morning assembly and comfortable travel during warm Terai months, all five GPS-tracked school buses will follow revised summer schedules starting Baisakh 2, 2082. Parents can review stop-by-stop pickup timings in the Facilities section or contact the Transport Coordinator.',
                'pinned_to_ticker' => false,
                'attachment_label' => 'Transport-Routes-Summer-2082.pdf',
            ],
        ]);
    }

    /**
     * @return Collection<int, object>
     */
    public static function galleryPhotos(): Collection
    {
        return collect([
            (object) ['id' => 1, 'code' => 'gal-1', 'title' => 'Main Academic Block & Morning Courtyard', 'category' => 'Campus', 'caption' => 'Sunlit campus courtyards at the National Academy Lahan-5 campus.', 'date_label' => 'Chaitra 2081', 'image_path' => 'images/campus_hero_lahan_1796636912852.jpg', 'sort_order' => 1],
            (object) ['id' => 2, 'code' => 'gal-2', 'title' => 'Senior Secondary Physics & Chemistry Wing', 'category' => 'Laboratories', 'caption' => 'Class 12 Science students performing quantitative titration and optical microscopy practicals.', 'date_label' => 'Falgun 2081', 'image_path' => 'images/science_lab_campus_1796636922491.jpg', 'sort_order' => 2],
            (object) ['id' => 3, 'code' => 'gal-3', 'title' => 'Central Reference Library & Digital Learning Hub', 'category' => 'Academic Life', 'caption' => 'Over 14,500 curated volumes paired with quiet reading tables and high-speed research terminals.', 'date_label' => 'Magh 2081', 'image_path' => 'images/library_computer_lab_1796636923620.jpg', 'sort_order' => 3],
            (object) ['id' => 4, 'code' => 'gal-4', 'title' => 'A Message from the Chairman', 'category' => 'Academic Life', 'caption' => 'Md. Mustafa Rahmani shares the school’s vision for accessible, inclusive and future-ready education.', 'date_label' => 'Poush 2081', 'image_path' => 'images/chairman.jpeg', 'sort_order' => 4],
            (object) ['id' => 5, 'code' => 'gal-5', 'title' => 'Medical Entrance Felicitation Ceremony', 'category' => 'Events', 'caption' => 'Honoring alumni who secured full MBBS government scholarships at IOM and BPKIHS.', 'date_label' => 'Kartik 2081', 'image_path' => 'images/achiever_female_scholar_1796636925347.jpg', 'sort_order' => 5],
            (object) ['id' => 6, 'code' => 'gal-6', 'title' => 'IOE Engineering Merit Orientation', 'category' => 'Events', 'caption' => 'Pulchowk Engineering rank holders sharing preparation strategies with Class 11 scholars.', 'date_label' => 'Ashwin 2081', 'image_path' => 'images/achiever_male_engineer_1796636925058.jpg', 'sort_order' => 6],
        ]);
    }

    /**
     * @return Collection<int, object>
     */
    public static function busRoutes(): Collection
    {
        return collect([
            (object) ['id' => 1, 'code' => 'Route A', 'corridor' => 'Lahan Bazar – Hospital Chowk – Padariya – Campus', 'pickup_time' => '6:15 AM / 9:10 AM', 'stops' => '12 Stops', 'coverage' => 'Lahan Wards 1–10', 'sort_order' => 1],
            (object) ['id' => 2, 'code' => 'Route B', 'corridor' => 'Dhangadhimai – Kasaha – Zero Mile – Campus', 'pickup_time' => '6:00 AM / 8:55 AM', 'stops' => '14 Stops', 'coverage' => 'Dhangadhimai & Lahan West', 'sort_order' => 2],
            (object) ['id' => 3, 'code' => 'Route C', 'corridor' => 'Golbazar – Choharwa – Mirchaiya Highway – Campus', 'pickup_time' => '5:50 AM / 8:45 AM', 'stops' => '16 Stops', 'coverage' => 'Golbazar & Mirchaiya', 'sort_order' => 3],
            (object) ['id' => 4, 'code' => 'Route D', 'corridor' => 'Rupani – Balan Bihul – Kalyanpur – Lahan East', 'pickup_time' => '6:05 AM / 9:00 AM', 'stops' => '11 Stops', 'coverage' => 'Eastern Siraha & Saptari Border', 'sort_order' => 4],
            (object) ['id' => 5, 'code' => 'Route E', 'corridor' => 'Sakhuwanankarkatti – Bhagwanpur – Thadi Road – Campus', 'pickup_time' => '6:10 AM / 9:05 AM', 'stops' => '10 Stops', 'coverage' => 'Southern Siraha Corridor', 'sort_order' => 5],
        ]);
    }

    /**
     * @return Collection<int, object>
     */
    public static function seePassedStudents(): Collection
    {
        return collect([
            (object) ['id' => 1, 'name' => 'Sita Mahato', 'gpa' => '3.95 GPA', 'batch' => 'SEE 2081', 'badge' => 'School & District Topper', 'photo_url' => asset('images/achiever_female_scholar_1796636925347.jpg')],
            (object) ['id' => 2, 'name' => 'Aayush Kumar Yadav', 'gpa' => '3.90 GPA', 'batch' => 'SEE 2081', 'badge' => 'A+ Distinction', 'photo_url' => asset('images/achiever_male_engineer_1796636925058.jpg')],
            (object) ['id' => 3, 'name' => 'Ritika Chaudhary', 'gpa' => '3.85 GPA', 'batch' => 'SEE 2081', 'badge' => 'A+ Distinction', 'photo_url' => null],
            (object) ['id' => 4, 'name' => 'Prashant Sah', 'gpa' => '3.80 GPA', 'batch' => 'SEE 2081', 'badge' => 'A+ Distinction', 'photo_url' => null],
            (object) ['id' => 5, 'name' => 'Niharika Mandal', 'gpa' => '3.75 GPA', 'batch' => 'SEE 2081', 'badge' => 'A+ Distinction', 'photo_url' => null],
            (object) ['id' => 6, 'name' => 'Bikash Thakur', 'gpa' => '3.70 GPA', 'batch' => 'SEE 2081', 'badge' => 'A+ Distinction', 'photo_url' => null],
        ]);
    }

    /**
     * @return Collection<int, object>
     */
    public static function plusTwoPassedStudents(): Collection
    {
        return collect([
            (object) ['id' => 1, 'name' => 'Priya Mandal', 'gpa' => '3.92 GPA', 'stream' => '+2 Management', 'batch' => 'Class 12 (2081)', 'photo_url' => asset('images/achiever_female_scholar_1796636925347.jpg')],
            (object) ['id' => 2, 'name' => 'Rohan Yadav', 'gpa' => '3.88 GPA', 'stream' => '+2 Science', 'batch' => 'Class 12 (2081)', 'photo_url' => asset('images/achiever_male_engineer_1796636925058.jpg')],
            (object) ['id' => 3, 'name' => 'Anjali Chaudhary', 'gpa' => '3.85 GPA', 'stream' => '+2 Science', 'batch' => 'Class 12 (2081)', 'photo_url' => null],
            (object) ['id' => 4, 'name' => 'Suman Kumar Sah', 'gpa' => '3.78 GPA', 'stream' => '+2 Science', 'batch' => 'Class 12 (2081)', 'photo_url' => null],
            (object) ['id' => 5, 'name' => 'Kritika Jha', 'gpa' => '3.74 GPA', 'stream' => '+2 Humanities', 'batch' => 'Class 12 (2081)', 'photo_url' => null],
            (object) ['id' => 6, 'name' => 'Dipesh Mahato', 'gpa' => '3.70 GPA', 'stream' => '+2 Management', 'batch' => 'Class 12 (2081)', 'photo_url' => null],
        ]);
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function calendarEvents(): array
    {
        return [
            ['bs_date' => '2083-01-01', 'title' => 'Nepali New Year 2083 Holiday', 'type' => 'Holiday'],
            ['bs_date' => '2083-01-06', 'title' => 'New Academic Session Begins (Nursery to Class 10)', 'type' => 'Academic'],
            ['bs_date' => '2083-01-12', 'title' => 'Class 11 Merit Scholarship Entrance Exam', 'type' => 'Admission'],
            ['bs_date' => '2083-01-18', 'title' => 'International Labour Day', 'type' => 'Holiday'],
            ['bs_date' => '2083-02-08', 'title' => 'Buddha Jayanti Holiday', 'type' => 'Holiday'],
            ['bs_date' => '2083-03-01', 'title' => 'First Unit Test & Practical Assessment', 'type' => 'Exam'],
            ['bs_date' => '2083-03-22', 'title' => 'Summer Vacation Begins (10 Days)', 'type' => 'Holiday'],
            ['bs_date' => '2083-04-30', 'title' => 'First Terminal Examination', 'type' => 'Exam'],
            ['bs_date' => '2083-05-13', 'title' => 'Parent-Teacher Conference & Result Day', 'type' => 'Academic'],
            ['bs_date' => '2083-06-03', 'title' => 'Constitution Day Holiday', 'type' => 'Holiday'],
            ['bs_date' => '2083-06-26', 'title' => 'Dashain & Tihar Vacation Begins', 'type' => 'Holiday'],
            ['bs_date' => '2083-07-30', 'title' => 'Classes Resume & +2 Practical Lab Intensive', 'type' => 'Academic'],
            ['bs_date' => '2083-08-18', 'title' => 'Inter-House Annual Sports Week', 'type' => 'Event'],
            ['bs_date' => '2083-08-28', 'title' => 'Second Terminal Examination Starts', 'type' => 'Exam'],
            ['bs_date' => '2083-09-10', 'title' => 'Winter Educational Excursion & Science Fair', 'type' => 'Event'],
            ['bs_date' => '2083-09-27', 'title' => 'Prithvi Jayanti Holiday', 'type' => 'Holiday'],
            ['bs_date' => '2083-10-01', 'title' => 'Maghe Sankranti Holiday', 'type' => 'Holiday'],
            ['bs_date' => '2083-10-09', 'title' => 'Saraswati Puja & Akshararambha (Nursery Admission)', 'type' => 'Admission'],
            ['bs_date' => '2083-10-29', 'title' => 'Pre-Board Examination (SEE & Class 12)', 'type' => 'Exam'],
            ['bs_date' => '2083-11-22', 'title' => 'Siraha Inter-School Science & Robotics Expo', 'type' => 'Event'],
            ['bs_date' => '2083-12-08', 'title' => 'Annual Final Examination', 'type' => 'Exam'],
            ['bs_date' => '2083-12-20', 'title' => 'Admissions Open for Session 2084/85', 'type' => 'Admission'],
            ['bs_date' => '2084-01-01', 'title' => 'Nepali New Year 2084 Holiday', 'type' => 'Holiday'],
            ['bs_date' => '2084-01-05', 'title' => 'New Academic Session 2084 Begins', 'type' => 'Academic'],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function classSubjects(): array
    {
        return [
            ['id' => 'nursery', 'label' => 'Nursery', 'wing' => 'Pre-Primary', 'subjects' => ['English Phonics & Rhymes', 'Nepali Varnamala', 'Pre-Math & Counting', 'Drawing & Coloring', 'Moral Habits & Play']],
            ['id' => 'lkg', 'label' => 'LKG', 'wing' => 'Pre-Primary', 'subjects' => ['English Reading & Cursive', 'Nepali Akshar & Words', 'Number Work & Shapes', 'General Knowledge & Nature', 'Art, Craft & Music']],
            ['id' => 'ukg', 'label' => 'UKG', 'wing' => 'Pre-Primary', 'subjects' => ['English Grammar & Storytelling', 'Nepali Reading & Writing', 'Elementary Mathematics', 'Environmental Awareness', 'Art, Craft & Physical Play']],
            ['id' => 'class-1', 'label' => 'Class 1', 'wing' => 'Basic Level', 'subjects' => ['English', 'Nepali', 'Mathematics', 'Serophero (Our Surroundings)', 'Computer Fundamentals', 'Moral & Creative Arts']],
            ['id' => 'class-2', 'label' => 'Class 2', 'wing' => 'Basic Level', 'subjects' => ['English', 'Nepali', 'Mathematics', 'Serophero (Our Surroundings)', 'Computer Fundamentals', 'General Knowledge & Arts']],
            ['id' => 'class-3', 'label' => 'Class 3', 'wing' => 'Basic Level', 'subjects' => ['English', 'Nepali', 'Mathematics', 'Science & Environment', 'Social Studies', 'Computer Science']],
            ['id' => 'class-4', 'label' => 'Class 4', 'wing' => 'Basic Level', 'subjects' => ['English', 'Nepali', 'Mathematics', 'Science & Technology', 'Social Studies & Human Values', 'Computer Science', 'Health & Physical Education']],
            ['id' => 'class-5', 'label' => 'Class 5', 'wing' => 'Basic Level', 'subjects' => ['English', 'Nepali', 'Mathematics', 'Science & Technology', 'Social Studies & Human Values', 'Computer Science', 'Health & Physical Education']],
            ['id' => 'class-6', 'label' => 'Class 6', 'wing' => 'Upper Basic', 'subjects' => ['Compulsory English', 'Compulsory Nepali', 'Compulsory Mathematics', 'Science & Technology', 'Social Studies', 'Computer Science', 'Health, Physical & Creative Arts']],
            ['id' => 'class-7', 'label' => 'Class 7', 'wing' => 'Upper Basic', 'subjects' => ['Compulsory English', 'Compulsory Nepali', 'Compulsory Mathematics', 'Science & Technology', 'Social Studies', 'Computer Science', 'Health, Physical & Creative Arts']],
            ['id' => 'class-8', 'label' => 'Class 8 (BLE)', 'wing' => 'Upper Basic', 'subjects' => ['Compulsory English', 'Compulsory Nepali', 'Compulsory Mathematics', 'Science & Technology', 'Social Studies', 'Computer Science', 'Optional Mathematics / Health & PE']],
            ['id' => 'class-9', 'label' => 'Class 9', 'wing' => 'Secondary', 'subjects' => ['Compulsory English', 'Compulsory Nepali', 'Compulsory Mathematics', 'Science & Technology', 'Social Studies', 'Optional Mathematics (Opt. I)', 'Computer Science / Economics / Accountancy (Opt. II)']],
            ['id' => 'class-10', 'label' => 'Class 10 (SEE)', 'wing' => 'Secondary', 'subjects' => ['Compulsory English', 'Compulsory Nepali', 'Compulsory Mathematics', 'Science & Technology', 'Social Studies', 'Optional Mathematics (Opt. I)', 'Computer Science / Economics / Accountancy (Opt. II)']],
            ['id' => 'class-11-sci', 'label' => 'Class 11 (+2 Science)', 'wing' => 'Senior Secondary', 'subjects' => ['Compulsory English', 'Compulsory Nepali', 'Physics', 'Chemistry', 'Mathematics / Biology', 'Computer Science (Elective)']],
            ['id' => 'class-12-sci', 'label' => 'Class 12 (+2 Science)', 'wing' => 'Senior Secondary', 'subjects' => ['Compulsory English', 'Compulsory Nepali', 'Physics', 'Chemistry', 'Mathematics / Biology', 'Computer Science (Elective)']],
            ['id' => 'class-11-mgmt', 'label' => 'Class 11 (+2 Mgmt)', 'wing' => 'Senior Secondary', 'subjects' => ['Compulsory English', 'Compulsory Nepali', 'Accountancy', 'Economics', 'Business Studies', 'Computer Science / Business Mathematics']],
            ['id' => 'class-12-mgmt', 'label' => 'Class 12 (+2 Mgmt)', 'wing' => 'Senior Secondary', 'subjects' => ['Compulsory English', 'Compulsory Nepali', 'Accountancy', 'Economics', 'Business Studies / Finance', 'Computer Science / Marketing']],
            ['id' => 'class-11-hum', 'label' => 'Class 11 (+2 Hum)', 'wing' => 'Senior Secondary', 'subjects' => ['Compulsory English', 'Compulsory Nepali', 'Social Studies & Life Skills', 'Major English / Sociology', 'Mass Communication / Rural Development', 'Nepali / Economics']],
            ['id' => 'class-12-hum', 'label' => 'Class 12 (+2 Hum)', 'wing' => 'Senior Secondary', 'subjects' => ['Compulsory English', 'Compulsory Nepali', 'Social Studies & Life Skills', 'Major English / Sociology', 'Mass Communication / Rural Development', 'Nepali / Economics']],
        ];
    }
}
