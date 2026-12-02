<?php

namespace Database\Seeders;

use App\Models\Badge;
use App\Models\Bookmark;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Discussion;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Module;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $badgesData = [
            ['slug' => 'first-step', 'name' => 'Langkah Pertama', 'name_en' => 'First Step', 'description' => 'Memulai perjalanan belajar di SkillUp.', 'description_en' => 'Started your learning journey on SkillUp.', 'icon' => 'sparkles', 'color' => '#6D5DF6', 'xp_threshold' => 0],
            ['slug' => 'fast-learner', 'name' => 'Pembelajar Cepat', 'name_en' => 'Fast Learner', 'description' => 'Mengumpulkan minimal 150 XP.', 'description_en' => 'Earned at least 150 XP.', 'icon' => 'zap', 'color' => '#8B5CF6', 'xp_threshold' => 150],
            ['slug' => 'quiz-master', 'name' => 'Juara Kuis', 'name_en' => 'Quiz Champion', 'description' => 'Mengumpulkan minimal 350 XP.', 'description_en' => 'Earned at least 350 XP.', 'icon' => 'trophy', 'color' => '#10B981', 'xp_threshold' => 350],
            ['slug' => 'skillup-scholar', 'name' => 'Cendekia SkillUp', 'name_en' => 'SkillUp Scholar', 'description' => 'Mengumpulkan minimal 700 XP.', 'description_en' => 'Earned at least 700 XP.', 'icon' => 'award', 'color' => '#F59E0B', 'xp_threshold' => 700],
        ];

        $badges = [];
        foreach ($badgesData as $b) {
            $badges[$b['slug']] = Badge::updateOrCreate(['slug' => $b['slug']], $b);
        }

        $admin = User::updateOrCreate(
            ['email' => 'admin@skillup.test'],
            [
                'name' => 'Administrator SkillUp',
                'password' => Hash::make('Admin12345'),
                'bio' => 'Pengelola utama platform pembelajaran interaktif SkillUp.',
                'avatar' => 'avatar-admin',
            ]
        );
        $admin->role = 'admin';
        $admin->xp = 500;
        $admin->level = 3;
        $admin->streak_days = 7;
        $admin->last_active_date = now()->toDateString();
        $admin->save();

        $siswa = User::updateOrCreate(
            ['email' => 'siswa@skillup.test'],
            [
                'name' => 'Nadia Pratama',
                'password' => Hash::make('Siswa12345'),
                'bio' => 'Mahasiswa teknologi yang antusias belajar web development dan desain produk.',
                'avatar' => 'avatar-1',
            ]
        );
        $siswa->role = 'student';
        $siswa->xp = 420;
        $siswa->level = 2;
        $siswa->streak_days = 5;
        $siswa->last_active_date = now()->toDateString();
        $siswa->save();

        $extraStudents = [
            ['name' => 'Raka Wijaya', 'email' => 'raka@skillup.test', 'xp' => 680, 'level' => 3, 'streak_days' => 9, 'avatar' => 'avatar-2'],
            ['name' => 'Tari Kusuma', 'email' => 'tari@skillup.test', 'xp' => 540, 'level' => 3, 'streak_days' => 6, 'avatar' => 'avatar-3'],
            ['name' => 'Bagas Mahendra', 'email' => 'bagas@skillup.test', 'xp' => 310, 'level' => 2, 'streak_days' => 4, 'avatar' => 'avatar-4'],
            ['name' => 'Sinta Maharani', 'email' => 'sinta@skillup.test', 'xp' => 210, 'level' => 1, 'streak_days' => 3, 'avatar' => 'avatar-5'],
        ];

        $peerUsers = [];
        foreach ($extraStudents as $st) {
            $u = User::updateOrCreate(
                ['email' => $st['email']],
                [
                    'name' => $st['name'],
                    'password' => Hash::make('Siswa12345'),
                    'bio' => 'Pelajar aktif di komunitas SkillUp.',
                    'avatar' => $st['avatar'],
                ]
            );
            $u->role = 'student';
            $u->xp = $st['xp'];
            $u->level = $st['level'];
            $u->streak_days = $st['streak_days'];
            $u->last_active_date = now()->toDateString();
            $u->save();
            $peerUsers[] = $u;
        }

        $categoriesData = [
            [
                'slug' => 'pemrograman',
                'name' => 'Pemrograman',
                'name_en' => 'Programming',
                'description' => 'Bangun aplikasi web modern, API, dan fondasi ilmu komputer praktis.',
                'description_en' => 'Build modern web applications, APIs, and practical computer science foundations.',
                'icon' => 'code-2',
                'color' => '#6D5DF6',
            ],
            [
                'slug' => 'desain',
                'name' => 'Desain',
                'name_en' => 'Design',
                'description' => 'Pelajari prinsip UI/UX, sistem desain, tipografi, dan prototyping interaktif.',
                'description_en' => 'Master UI/UX principles, design systems, typography, and interactive prototyping.',
                'icon' => 'palette',
                'color' => '#EC4899',
            ],
            [
                'slug' => 'bisnis',
                'name' => 'Bisnis',
                'name_en' => 'Business',
                'description' => 'Kuasai strategi pemasaran digital, produk, dan pertumbuhan bisnis modern.',
                'description_en' => 'Master digital marketing strategy, product thinking, and modern business growth.',
                'icon' => 'briefcase',
                'color' => '#10B981',
            ],
            [
                'slug' => 'bahasa',
                'name' => 'Bahasa',
                'name_en' => 'Languages',
                'description' => 'Tingkatkan kemampuan komunikasi profesional dan bahasa Inggris untuk karier global.',
                'description_en' => 'Elevate your professional communication and English fluency for global careers.',
                'icon' => 'languages',
                'color' => '#F59E0B',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        $coursesSpec = [
            [
                'category' => 'pemrograman',
                'slug' => 'dasar-pengembangan-web-modern',
                'title' => 'Dasar Pengembangan Web Modern',
                'title_en' => 'Modern Web Development Basics',
                'description' => 'Pelajari HTML semantik, CSS Grid/Flexbox modern, serta JavaScript interaktif untuk membangun situs web cepat dan responsif dari nol.',
                'description_en' => 'Learn semantic HTML, modern CSS Grid/Flexbox, and interactive JavaScript to build fast, responsive websites from scratch.',
                'instructor_name' => 'Dimas Aditya',
                'instructor_title' => 'Senior Full-Stack Engineer',
                'instructor_title_en' => 'Senior Full-Stack Engineer',
                'level' => 'beginner',
                'duration_hours' => 8,
                'thumbnail_theme' => 'violet',
                'rating' => 4.9,
                'students_count' => 1420,
                'is_featured' => true,
                'video_id' => 'UB1O30fR-EE',
                'modules' => [
                    [
                        'title' => 'Fondasi Struktur & Tata Letak Web',
                        'title_en' => 'Web Structure & Layout Foundations',
                        'lessons' => [
                            ['HTML Semantik dan Aksesibilitas', 'Semantic HTML & Accessibility', 12, 'Memahami elemen semantik seperti header, main, section, dan article agar halaman mudah dibaca mesin pencari dan screen reader.', 'Understand semantic elements like header, main, section, and article so pages are accessible and SEO-friendly.'],
                            ['CSS Modern dengan Flexbox dan Grid', 'Modern CSS with Flexbox & Grid', 16, 'Mengatur tata letak dua dimensi menggunakan CSS Grid dan penjajaran komponen fleksibel dengan Flexbox tanpa hack.', 'Arrange two-dimensional layouts with CSS Grid and align flexible components cleanly with Flexbox.'],
                            ['Desain Responsif Mobile-First', 'Mobile-First Responsive Design', 14, 'Menerapkan media query dan unit relatif (rem, clamp, vw) agar tampilan konsisten dari layar ponsel 375px hingga desktop lebar.', 'Apply media queries and fluid units (rem, clamp, vw) so layouts stay crisp from 375px mobile screens to wide desktops.'],
                        ],
                    ],
                    [
                        'title' => 'Interaktivitas JavaScript',
                        'title_en' => 'JavaScript Interactivity',
                        'lessons' => [
                            ['Manipulasi DOM dan Event Listener', 'DOM Manipulation & Event Listeners', 15, 'Mengubah elemen halaman secara dinamis, menangani klik serta input formulir dengan JavaScript modern (ES6+).', 'Dynamically update page elements and handle clicks and form inputs with modern ES6+ JavaScript.'],
                            ['Mengambil Data dengan Fetch API', 'Fetching Data with Fetch API', 18, 'Memahami asynchronous JavaScript (async/await) untuk berkomunikasi dengan REST API dan menampilkan status loading.', 'Master asynchronous JavaScript (async/await) to communicate with REST APIs and render loading states cleanly.'],
                        ],
                    ],
                ],
                'questions' => [
                    ['Elemen HTML manakah yang paling tepat untuk membungkus konten utama unik pada halaman?', 'Which HTML element is most appropriate for wrapping the unique primary content of a page?', ['<div class="top">', '<main>', '<span>', '<aside>'], ['<div class="top">', '<main>', '<span>', '<aside>'], 1, 'Tag <main> menandai konten inti halaman untuk aksesibilitas.', 'The <main> tag marks the core page content for accessibility.'],
                    ['Properti CSS mana yang mengaktifkan tata letak Grid?', 'Which CSS property activates a Grid layout?', ['display: flex', 'display: grid', 'position: grid', 'layout: grid'], ['display: flex', 'display: grid', 'position: grid', 'layout: grid'], 1, 'display: grid mengubah elemen menjadi grid container.', 'display: grid turns an element into a grid container.'],
                    ['Pendekatan mobile-first berarti menulis gaya dasar untuk...', 'A mobile-first approach means writing base styles for...', ['Layar besar terlebih dahulu', 'Layar kecil terlebih dahulu lalu bertahap ke besar', 'Hanya perangkat iOS', 'Browser cetak'], ['Large screens first', 'Small screens first then scaling up', 'iOS devices only', 'Print browsers'], 1, 'Mobile-first memulai dari ukuran layar kecil lalu menambahkan breakpoint lebih lebar.', 'Mobile-first starts from small screens and layers wider breakpoints.'],
                    ['Kata kunci JavaScript untuk menunggu hasil Promise di dalam fungsi async adalah...', 'The JavaScript keyword used to wait for a Promise inside an async function is...', ['defer', 'yield', 'await', 'pause'], ['defer', 'yield', 'await', 'pause'], 2, 'await menjeda eksekusi fungsi async hingga Promise selesai.', 'await pauses an async function until the Promise settles.'],
                    ['Metode DOM modern untuk memilih elemen pertama yang cocok dengan selector CSS adalah...', 'The modern DOM method to select the first element matching a CSS selector is...', ['getElementByCSS()', 'querySelector()', 'findNode()', 'selectOne()'], ['getElementByCSS()', 'querySelector()', 'findNode()', 'selectOne()'], 1, 'document.querySelector() mengembalikan elemen pertama yang cocok.', 'document.querySelector() returns the first matching element.'],
                ],
            ],
            [
                'category' => 'pemrograman',
                'slug' => 'python-untuk-pemula-dan-data',
                'title' => 'Python untuk Pemula & Analisis Data',
                'title_en' => 'Python for Beginners & Data Analysis',
                'description' => 'Mulai pemrograman Python dari dasar logika, struktur data, hingga mengolah dataset nyata dengan teknik analisis yang rapi.',
                'description_en' => 'Start programming in Python from core logic and data structures to cleaning and analyzing real-world datasets.',
                'instructor_name' => 'Rizky Ramadhan',
                'instructor_title' => 'Data Scientist & Educator',
                'instructor_title_en' => 'Data Scientist & Educator',
                'level' => 'beginner',
                'duration_hours' => 10,
                'thumbnail_theme' => 'indigo',
                'rating' => 4.8,
                'students_count' => 1185,
                'is_featured' => true,
                'video_id' => 'rfscVS0vtbw',
                'modules' => [
                    [
                        'title' => 'Sintaks Dasar & Struktur Data Python',
                        'title_en' => 'Python Basics & Data Structures',
                        'lessons' => [
                            ['Variabel, Tipe Data, dan Percabangan', 'Variables, Data Types, and Conditionals', 14, 'Mengenal int, float, str, bool, serta kontrol alur if/elif/else dalam Python.', 'Explore int, float, str, bool, and if/elif/else control flow in Python.'],
                            ['List, Dictionary, dan Perulangan', 'Lists, Dictionaries, and Loops', 16, 'Mengelola koleksi data menggunakan list, dict, dan list comprehension yang ringkas.', 'Manage data collections with list, dict, and concise list comprehensions.'],
                        ],
                    ],
                    [
                        'title' => 'Fungsi & Pengolahan Data',
                        'title_en' => 'Functions & Data Processing',
                        'lessons' => [
                            ['Menulis Fungsi Modular yang Bersih', 'Writing Clean Modular Functions', 15, 'Membuat fungsi dengan parameter default, type hint, dan docstring agar kode mudah dipelihara.', 'Write functions with default parameters, type hints, and docstrings for maintainability.'],
                            ['Membaca CSV dan Ringkasan Statistik', 'Reading CSV Files & Summary Stats', 20, 'Mengimpor file CSV, membersihkan nilai kosong, dan menghitung rata-rata serta distribusi data.', 'Import CSV files, clean missing values, and compute averages and data distributions.'],
                        ],
                    ],
                ],
                'questions' => [
                    ['Struktur data Python yang menyimpan pasangan key dan value adalah...', 'Which Python data structure stores key-value pairs?', ['list', 'tuple', 'dictionary', 'set'], ['list', 'tuple', 'dictionary', 'set'], 2, 'Dictionary (dict) memetakan key unik ke value.', 'A dictionary (dict) maps unique keys to values.'],
                    ['Kata kunci untuk mendefinisikan fungsi di Python adalah...', 'The keyword to define a function in Python is...', ['function', 'def', 'func', 'lambda_def'], ['function', 'def', 'func', 'lambda_def'], 1, 'def digunakan untuk mendeklarasikan fungsi.', 'def declares a Python function.'],
                    ['Apa tipe data dari nilai True di Python?', 'What is the data type of True in Python?', ['str', 'int', 'bool', 'bit'], ['str', 'int', 'bool', 'bit'], 2, 'True dan False bertipe boolean (bool).', 'True and False are boolean (bool) values.'],
                    ['Simbol untuk menulis komentar satu baris di Python adalah...', 'The symbol for a single-line comment in Python is...', ['//', '#', '/*', '--'], ['//', '#', '/*', '--'], 1, 'Tanda pagar # memulai komentar satu baris di Python.', 'The hash # starts a single-line comment in Python.'],
                    ['Fungsi bawaan untuk mengetahui jumlah item dalam sebuah list adalah...', 'The built-in function to get the length of a list is...', ['size()', 'count()', 'len()', 'length()'], ['size()', 'count()', 'len()', 'length()'], 2, 'len(my_list) mengembalikan jumlah elemen.', 'len(my_list) returns the item count.'],
                ],
            ],
            [
                'category' => 'desain',
                'slug' => 'fundamental-desain-ui-ux',
                'title' => 'Fundamental Desain UI/UX Modern',
                'title_en' => 'Modern UI/UX Design Fundamentals',
                'description' => 'Pahami riset pengguna, arsitektur informasi, hierarki visual, dan tata letak antarmuka yang bersih serta nyaman dipakai.',
                'description_en' => 'Understand user research, information architecture, visual hierarchy, and clean interface layouts users love.',
                'instructor_name' => 'Alya Zahira',
                'instructor_title' => 'Lead Product Designer',
                'instructor_title_en' => 'Lead Product Designer',
                'level' => 'beginner',
                'duration_hours' => 7,
                'thumbnail_theme' => 'pink',
                'rating' => 4.9,
                'students_count' => 980,
                'is_featured' => true,
                'video_id' => 'c9Wg6Cb_YlU',
                'modules' => [
                    [
                        'title' => 'Fondasi Pengalaman Pengguna (UX)',
                        'title_en' => 'User Experience (UX) Foundations',
                        'lessons' => [
                            ['Empati Pengguna dan User Persona', 'User Empathy & User Personas', 13, 'Mengidentifikasi kebutuhan pengguna nyata melalui wawancara singkat dan menyusun persona yang terarah.', 'Identify real user needs through brief interviews and craft focused personas.'],
                            ['User Flow dan Wireframing Cepat', 'User Flows & Rapid Wireframing', 15, 'Memetakan langkah pengguna dari masuk hingga tujuan tercapai sebelum menyentuh warna dan font.', 'Map user steps from entry to goal completion before picking colors or fonts.'],
                        ],
                    ],
                    [
                        'title' => 'Estetika Antarmuka (UI)',
                        'title_en' => 'Interface Aesthetics (UI)',
                        'lessons' => [
                            ['Hierarki Visual, Spasi, dan Grid 8pt', 'Visual Hierarchy, Spacing & 8pt Grid', 16, 'Menggunakan white space, skala tipografi, dan sistem spasi 8pt agar antarmuka terasa lega dan rapi.', 'Use white space, typographic scale, and an 8pt spacing grid for breathable, tidy interfaces.'],
                            ['Teori Warna dan Kontras Aksesibel', 'Color Theory & Accessible Contrast', 14, 'Menyeimbangkan warna primer, netral, dan rasio kontras WCAG AA agar nyaman dibaca di mode terang maupun gelap.', 'Balance primary colors, neutrals, and WCAG AA contrast ratios for both light and dark modes.'],
                        ],
                    ],
                ],
                'questions' => [
                    ['Apa tujuan utama membuat wireframe low-fidelity?', 'What is the primary goal of a low-fidelity wireframe?', ['Memilih efek bayangan akhir', 'Menata struktur dan alur informasi sebelum detail visual', 'Menulis query SQL', 'Mengoptimalkan SEO server'], ['Choosing final shadows', 'Organizing structure and flow before visual polish', 'Writing SQL queries', 'Optimizing server SEO'], 1, 'Wireframe low-fidelity berfokus pada struktur tata letak dan alur.', 'Low-fidelity wireframes focus on layout structure and flow.'],
                    ['Sistem grid spasi populer yang menggunakan kelipatan piksel konsisten adalah...', 'A popular spacing grid system using consistent pixel multiples is...', ['5pt Grid', '8pt Grid', '13pt Grid', '21pt Grid'], ['5pt Grid', '8pt Grid', '13pt Grid', '21pt Grid'], 1, '8pt Grid memudahkan konsistensi jarak antar komponen.', 'The 8pt grid keeps spacing consistent across components.'],
                    ['Rasio kontras minimum WCAG AA untuk teks normal umumnya adalah...', 'The minimum WCAG AA contrast ratio for normal text is generally...', ['1.5 : 1', '2.5 : 1', '4.5 : 1', '10 : 1'], ['1.5 : 1', '2.5 : 1', '4.5 : 1', '10 : 1'], 2, 'WCAG AA mensyaratkan minimal 4.5:1 untuk teks reguler.', 'WCAG AA requires at least 4.5:1 for regular body text.'],
                    ['White space dalam desain UI berfungsi untuk...', 'White space in UI design helps to...', ['Memboroskan layar', 'Meningkatkan keterbacaan dan fokus pengguna', 'Menghilangkan navigasi', 'Memperberat loading'], ['Waste screen area', 'Improve readability and user focus', 'Remove navigation', 'Slow down loading'], 1, 'Ruang kosong memberi jeda visual dan memperjelas hierarki.', 'White space creates visual breathing room and clearer hierarchy.'],
                    ['Dokumen representasi karakter pengguna berdasarkan riset disebut...', 'A fictional user archetype synthesized from research is called a...', ['Sitemap', 'User Persona', 'Database Schema', 'Styleguide'], ['Sitemap', 'User Persona', 'Database Schema', 'Styleguide'], 1, 'User Persona merangkum tujuan, perilaku, dan kendala pengguna.', 'A User Persona summarizes user goals, behaviors, and pain points.'],
                ],
            ],
            [
                'category' => 'desain',
                'slug' => 'sistem-desain-dan-prototyping',
                'title' => 'Sistem Desain & Prototyping Interaktif',
                'title_en' => 'Design Systems & Interactive Prototyping',
                'description' => 'Bangun pustaka komponen yang reusable, token desain (warna, tipografi, radius), dan prototype klik-able untuk pengujian usability.',
                'description_en' => 'Build reusable component libraries, design tokens (color, type, radius), and clickable prototypes for usability testing.',
                'instructor_name' => 'Farhan Nugroho',
                'instructor_title' => 'Design Systems Architect',
                'instructor_title_en' => 'Design Systems Architect',
                'level' => 'intermediate',
                'duration_hours' => 9,
                'thumbnail_theme' => 'teal',
                'rating' => 4.7,
                'students_count' => 760,
                'is_featured' => true,
                'video_id' => 'RYDiDpW2VkM',
                'modules' => [
                    [
                        'title' => 'Design Tokens & Komponen Atomik',
                        'title_en' => 'Design Tokens & Atomic Components',
                        'lessons' => [
                            ['Merancang Design Tokens Lintas Platform', 'Designing Cross-Platform Design Tokens', 15, 'Mengubah warna, radius, dan elevasi menjadi token semantik seperti --surface-card dan --accent-primary.', 'Turn colors, radii, and elevation into semantic tokens such as --surface-card and --accent-primary.'],
                            ['Varian Tombol, Input, dan Status Interaktif', 'Button, Input & State Variants', 16, 'Mendokumentasikan state default, hover, focus-visible, disabled, dan error untuk seluruh komponen form.', 'Document default, hover, focus-visible, disabled, and error states across form components.'],
                        ],
                    ],
                    [
                        'title' => 'Prototyping & Usability Testing',
                        'title_en' => 'Prototyping & Usability Testing',
                        'lessons' => [
                            ['Menghubungkan Alur & Micro-Interactions', 'Connecting Flows & Micro-Interactions', 18, 'Menambahkan transisi halus dan umpan balik mikro pada prototype agar terasa seperti produk nyata.', 'Add smooth transitions and micro-feedback to prototypes so they feel like real products.'],
                            ['Evaluasi Prototype dengan 5 Pengguna', 'Testing Prototypes with 5 Users', 14, 'Menjalankan sesi usability testing singkat untuk menemukan hambatan navigasi sebelum masuk tahap coding.', 'Run concise usability tests to catch navigation friction before engineering begins.'],
                        ],
                    ],
                ],
                'questions' => [
                    ['Apa keuntungan utama penggunaan design tokens semantik?', 'What is the main benefit of semantic design tokens?', ['Membuat CSS lebih panjang', 'Memudahkan dukungan tema terang/gelap dan konsistensi', 'Menghapus kebutuhan browser', 'Menggantikan HTML'], ['Longer CSS files', 'Simplifying light/dark themes and consistency', 'Removing browser needs', 'Replacing HTML'], 1, 'Token semantik memisahkan peran warna dari nilai hex mentah.', 'Semantic tokens separate design intent from raw hex values.'],
                    ['State komponen yang sangat penting untuk aksesibilitas keyboard adalah...', 'Which component state is critical for keyboard accessibility?', ['hover', 'focus-visible', 'drag', 'print'], ['hover', 'focus-visible', 'drag', 'print'], 1, 'focus-visible menunjukkan elemen yang sedang aktif saat navigasi Tab.', 'focus-visible clearly indicates active focus during Tab navigation.'],
                    ['Dalam metodologi Atomic Design, tombol dan input termasuk tingkat...', 'In Atomic Design, buttons and inputs belong to which level?', ['Atoms', 'Templates', 'Pages', 'Organisms'], ['Atoms', 'Templates', 'Pages', 'Organisms'], 0, 'Atoms adalah komponen antarmuka paling dasar.', 'Atoms are the smallest foundational UI building blocks.'],
                    ['Berapa banyak peserta pengujian usability kualitatif yang sering direkomendasikan Nielsen untuk menemukan mayoritas isu?', 'How many qualitative usability test participants did Nielsen famously recommend to uncover most issues?', ['1 orang', '5 orang', '50 orang', '500 orang'], ['1 user', '5 users', '50 users', '500 users'], 1, 'Pengujian dengan 5 pengguna biasanya mengungkap sebagian besar masalah utama.', 'Testing with 5 users typically uncovers the majority of core usability issues.'],
                    ['Prototype interaktif dibuat sebelum coding penuh terutama untuk...', 'Interactive prototypes are built before full coding primarily to...', ['Menguji alur dan memvalidasi ide dengan biaya rendah', 'Mengganti database server', 'Menambah ukuran bundle', 'Menulis migrasi SQL'], ['Test flows and validate ideas at low cost', 'Replace database servers', 'Increase bundle size', 'Write SQL migrations'], 0, 'Validasi dini menghemat waktu pengembangan yang mahal.', 'Early validation avoids costly rework during development.'],
                ],
            ],
            [
                'category' => 'bisnis',
                'slug' => 'strategi-pemasaran-digital',
                'title' => 'Strategi Pemasaran Digital Terukur',
                'title_en' => 'Measurable Digital Marketing Strategy',
                'description' => 'Rancang corong akuisisi pelanggan, konten bernilai tinggi, SEO dasar, dan analitik konversi untuk produk digital.',
                'description_en' => 'Design customer acquisition funnels, high-value content, foundational SEO, and conversion analytics for digital products.',
                'instructor_name' => 'Sari Dewi Lestari',
                'instructor_title' => 'Growth Marketing Lead',
                'instructor_title_en' => 'Growth Marketing Lead',
                'level' => 'beginner',
                'duration_hours' => 6,
                'thumbnail_theme' => 'emerald',
                'rating' => 4.8,
                'students_count' => 890,
                'is_featured' => true,
                'video_id' => 'bixR-KIJKYM',
                'modules' => [
                    [
                        'title' => 'Customer Journey & Funnel',
                        'title_en' => 'Customer Journey & Funnel',
                        'lessons' => [
                            ['Memahami Funnel AARRR (Pirate Metrics)', 'Understanding the AARRR Funnel', 14, 'Mengukur Acquisition, Activation, Retention, Referral, dan Revenue untuk pertumbuhan berkelanjutan.', 'Track Acquisition, Activation, Retention, Referral, and Revenue for sustainable growth.'],
                            ['Menulis Copywriting Landing Page yang Jelas', 'Writing Clear Landing Page Copy', 13, 'Menyusun proposisi nilai, subjudul yang menjawab masalah pengguna, dan ajakan bertindak (CTA) yang kuat.', 'Craft clear value propositions, problem-solving subheadings, and compelling CTAs.'],
                        ],
                    ],
                    [
                        'title' => 'SEO & Konten Organik',
                        'title_en' => 'SEO & Organic Content',
                        'lessons' => [
                            ['Riset Kata Kunci dan Intent Pencarian', 'Keyword Research & Search Intent', 15, 'Memilih topik konten berdasarkan pertanyaan nyata audiens agar trafik organik bertumbuh konsisten.', 'Select content topics around real audience questions to compound organic traffic.'],
                            ['Evaluasi Metrik Konversi Sederhana', 'Evaluating Core Conversion Metrics', 12, 'Membaca CTR, bounce rate, dan conversion rate untuk menyempurnakan kampanye berikutnya.', 'Interpret CTR, bounce rate, and conversion rate to refine upcoming campaigns.'],
                        ],
                    ],
                ],
                'questions' => [
                    ['Huruf "R" pertama dalam framework AARRR merujuk pada...', 'The first "R" in the AARRR framework stands for...', ['Reach', 'Retention', 'Ranking', 'Report'], ['Reach', 'Retention', 'Ranking', 'Report'], 1, 'AARRR adalah Acquisition, Activation, Retention, Referral, Revenue.', 'AARRR stands for Acquisition, Activation, Retention, Referral, Revenue.'],
                    ['Persentase pengunjung yang melakukan tindakan yang diinginkan disebut...', 'The percentage of visitors who complete a desired action is called...', ['Impression', 'Conversion Rate', 'Latency', 'Bandwidth'], ['Impression', 'Conversion Rate', 'Latency', 'Bandwidth'], 1, 'Conversion rate mengukur efektivitas halaman mengubah pengunjung menjadi pendaftar/pembeli.', 'Conversion rate measures how effectively a page converts visitors.'],
                    ['Meta description pada HTML membantu...', 'HTML meta descriptions help...', ['Mempercepat CPU server', 'Menjelaskan ringkasan halaman pada hasil pencarian', 'Menghapus password', 'Membuat tabel SQL'], ['Speed up server CPU', 'Summarize pages in search results', 'Delete passwords', 'Create SQL tables'], 1, 'Meta description meningkatkan daya tarik klik (CTR) di mesin pencari.', 'Meta descriptions improve click-through rates on search engines.'],
                    ['Bagian landing page yang berisi ajakan klik utama disebut...', 'The landing page element prompting the primary click action is called a...', ['CTA (Call to Action)', 'DNS', 'API Key', 'Breadcrumb'], ['CTA (Call to Action)', 'DNS', 'API Key', 'Breadcrumb'], 0, 'CTA mengarahkan pengguna ke aksi berikutnya.', 'A CTA guides users to the next key action.'],
                    ['Mengapa retensi pelanggan lebih hemat dibanding akuisisi terus-menerus?', 'Why is customer retention often more cost-effective than constant acquisition?', ['Karena pengguna aktif sudah mengenal nilai produk', 'Karena server dimatikan', 'Karena tidak butuh produk', 'Karena iklan selalu gratis'], ['Active users already understand the product value', 'Servers are turned off', 'No product is needed', 'Ads are always free'], 0, 'Pelanggan yang bertahan cenderung kembali dan merekomendasikan produk.', 'Retained users return and drive referrals at lower cost.'],
                ],
            ],
            [
                'category' => 'bisnis',
                'slug' => 'manajemen-produk-dan-startup',
                'title' => 'Manajemen Produk & Eksekusi Startup',
                'title_en' => 'Product Management & Startup Execution',
                'description' => 'Pelajari cara memvalidasi masalah, menyusun roadmap produk, menentukan prioritas fitur MVP, dan berkolaborasi dengan tim engineering.',
                'description_en' => 'Learn how to validate problems, shape product roadmaps, prioritize MVP features, and collaborate with engineering teams.',
                'instructor_name' => 'Hendra Kusuma',
                'instructor_title' => 'VP of Product',
                'instructor_title_en' => 'VP of Product',
                'level' => 'intermediate',
                'duration_hours' => 7,
                'thumbnail_theme' => 'amber',
                'rating' => 4.8,
                'students_count' => 645,
                'is_featured' => false,
                'video_id' => 'yUOC-Y0f5ZQ',
                'modules' => [
                    [
                        'title' => 'Validasi Masalah & MVP',
                        'title_en' => 'Problem Validation & MVP',
                        'lessons' => [
                            ['Merumuskan Problem Statement yang Tajam', 'Crafting a Sharp Problem Statement', 14, 'Membedakan gejala permukaan dengan akar masalah pengguna sebelum membangun fitur baru.', 'Separate surface symptoms from root user problems before building new features.'],
                            ['Menentukan Minimum Viable Product (MVP)', 'Scoping a Minimum Viable Product (MVP)', 16, 'Memilih cakupan fitur paling ringkas yang sudah memberi nilai nyata bagi pengguna awal.', 'Select the leanest feature scope that delivers real value to early adopters.'],
                        ],
                    ],
                    [
                        'title' => 'Prioritisasi & Roadmap',
                        'title_en' => 'Prioritization & Roadmaps',
                        'lessons' => [
                            ['Kerangka Prioritas RICE dan MoSCoW', 'RICE & MoSCoW Prioritization', 15, 'Menilai Reach, Impact, Confidence, dan Effort secara objektif dalam menentukan urutan pengembangan.', 'Score Reach, Impact, Confidence, and Effort objectively when sequencing development.'],
                            ['Menulis PRD Ringkas untuk Tim Teknis', 'Writing Concise PRDs for Engineers', 14, 'Menyusun Product Requirements Document berisi tujuan, user story, dan acceptance criteria yang jelas.', 'Write Product Requirements Documents with clear goals, user stories, and acceptance criteria.'],
                        ],
                    ],
                ],
                'questions' => [
                    ['Apa kepanjangan MVP dalam pengembangan produk startup?', 'What does MVP stand for in startup product development?', ['Most Valuable Player', 'Minimum Viable Product', 'Maximum Visual Prototype', 'Managed Virtual Platform'], ['Most Valuable Player', 'Minimum Viable Product', 'Maximum Visual Prototype', 'Managed Virtual Platform'], 1, 'MVP adalah versi produk paling ringkas untuk memvalidasi nilai.', 'MVP is the leanest product version to validate value.'],
                    ['Dalam kerangka RICE, huruf "E" adalah singkatan dari...', 'In the RICE prioritization framework, "E" stands for...', ['Engagement', 'Effort', 'Equity', 'Execution'], ['Engagement', 'Effort', 'Equity', 'Execution'], 1, 'RICE = Reach, Impact, Confidence, Effort.', 'RICE = Reach, Impact, Confidence, Effort.'],
                    ['Kriteria terukur yang menandakan sebuah user story selesai disebut...', 'Testable criteria defining when a user story is done are called...', ['Acceptance Criteria', 'Color Palette', 'Cache Key', 'Error Log'], ['Acceptance Criteria', 'Color Palette', 'Cache Key', 'Error Log'], 0, 'Acceptance criteria memastikan pemahaman seragam antara PM dan developer.', 'Acceptance criteria align PMs and engineers on expected behavior.'],
                    ['Mengapa tim disarankan memvalidasi masalah sebelum membuat produk penuh?', 'Why should teams validate the problem before building a full product?', ['Agar terhindar dari membangun fitur yang tidak dibutuhkan pengguna', 'Supaya kode lebih rumit', 'Untuk menunda peluncuran tanpa alasan', 'Agar database kosong'], ['To avoid building features nobody needs', 'To make code more complex', 'To delay launches needlessly', 'To keep databases empty'], 0, 'Validasi mencegah pemborosan waktu dan biaya.', 'Validation prevents wasted engineering effort.'],
                    ['Kategori "Must Have" dalam metode MoSCoW berarti fitur tersebut...', 'The "Must Have" category in MoSCoW means a feature is...', ['Opsional untuk tahun depan', 'Wajib ada agar rilis berfungsi sesuai tujuan inti', 'Tidak boleh dibuat', 'Hanya kosmetik'], ['Optional for next year', 'Essential for the release to meet its core goal', 'Never built', 'Purely cosmetic'], 1, 'Must Have adalah persyaratan kritis untuk rilis.', 'Must Have items are critical for the release.'],
                ],
            ],
            [
                'category' => 'bahasa',
                'slug' => 'bahasa-inggris-untuk-karier-tech',
                'title' => 'Bahasa Inggris untuk Karier Teknologi',
                'title_en' => 'English for Tech Careers',
                'description' => 'Kuasai kosakata teknis, komunikasi daily stand-up, penulisan dokumentasi, dan wawancara kerja berbahasa Inggris di industri teknologi.',
                'description_en' => 'Master technical vocabulary, daily stand-up communication, documentation writing, and English tech interviews.',
                'instructor_name' => 'Clara Wijaya',
                'instructor_title' => 'Technical Communication Coach',
                'instructor_title_en' => 'Technical Communication Coach',
                'level' => 'beginner',
                'duration_hours' => 6,
                'thumbnail_theme' => 'blue',
                'rating' => 4.9,
                'students_count' => 1050,
                'is_featured' => false,
                'video_id' => 'hE6I9apUMVE',
                'modules' => [
                    [
                        'title' => 'Komunikasi Tim & Rapat Harian',
                        'title_en' => 'Team Communication & Stand-ups',
                        'lessons' => [
                            ['Menjelaskan Progres di Daily Stand-up', 'Giving Clear Daily Stand-up Updates', 12, 'Pola kalimat ringkas untuk menyampaikan apa yang sudah selesai, rencana hari ini, dan blocker secara profesional.', 'Concise phrasing to share completed work, today’s plan, and blockers professionally.'],
                            ['Memberikan Code Review yang Konstruktif', 'Writing Constructive Code Reviews', 14, 'Menggunakan bahasa sopan, spesifik, dan kolaboratif saat memberi masukan pada Pull Request rekan tim.', 'Use polite, specific, collaborative phrasing when reviewing teammates’ pull requests.'],
                        ],
                    ],
                    [
                        'title' => 'Dokumentasi & Wawancara Teknis',
                        'title_en' => 'Documentation & Tech Interviews',
                        'lessons' => [
                            ['Menulis README dan Bug Report yang Jelas', 'Writing Clear READMEs & Bug Reports', 13, 'Menyusun langkah reproduksi bug, hasil yang diharapkan, serta dokumentasi instalasi dalam Bahasa Inggris baku.', 'Structure reproduction steps, expected results, and setup docs in crisp technical English.'],
                            ['Menjawab Pertanyaan Behavioral Metode STAR', 'Answering Behavioral Interviews with STAR', 16, 'Menjelaskan Situation, Task, Action, dan Result dari proyek nyata dengan percaya diri.', 'Explain Situation, Task, Action, and Result from real projects with confidence.'],
                        ],
                    ],
                ],
                'questions' => [
                    ['Dalam daily stand-up, istilah untuk kendala yang menghambat pekerjaan adalah...', 'In a daily stand-up, a word for an obstacle holding back progress is a...', ['Blocker', 'Commit', 'Compiler', 'Footer'], ['Blocker', 'Commit', 'Compiler', 'Footer'], 0, '"Blocker" menandakan hambatan yang butuh bantuan tim.', 'A "blocker" indicates an impediment needing attention.'],
                    ['Huruf "R" dalam metode wawancara STAR berarti...', 'The "R" in the STAR interview method stands for...', ['Runtime', 'Result', 'Refactor', 'Review'], ['Runtime', 'Result', 'Refactor', 'Review'], 1, 'STAR = Situation, Task, Action, Result.', 'STAR = Situation, Task, Action, Result.'],
                    ['Kalimat code review manakah yang paling konstruktif?', 'Which code review comment is the most constructive?', ['This code is terrible.', 'Consider extracting this helper to avoid duplication.', 'Why did you write this?', 'Delete everything.'], ['This code is terrible.', 'Consider extracting this helper to avoid duplication.', 'Why did you write this?', 'Delete everything.'], 1, 'Saran yang spesifik dan sopan mendorong kolaborasi sehat.', 'Specific, respectful suggestions foster healthy collaboration.'],
                    ['Bagian bug report yang menjelaskan cara memicu error langkah demi langkah disebut...', 'The bug report section explaining how to trigger an error step-by-step is...', ['Steps to Reproduce', 'License', 'Changelog', 'Footer'], ['Steps to Reproduce', 'License', 'Changelog', 'Footer'], 0, 'Steps to Reproduce memudahkan tim menelusuri masalah.', 'Steps to Reproduce help engineers verify and fix the issue.'],
                    ['Singkatan PR dalam kolaborasi Git biasanya merujuk pada...', 'The abbreviation PR in Git collaboration typically stands for...', ['Public Relation', 'Pull Request', 'Page Rank', 'Private Route'], ['Public Relation', 'Pull Request', 'Page Rank', 'Private Route'], 1, 'Pull Request adalah pengajuan penggabungan perubahan kode.', 'A Pull Request proposes merging code changes for review.'],
                ],
            ],
            [
                'category' => 'bahasa',
                'slug' => 'komunikasi-bisnis-profesional',
                'title' => 'Komunikasi Bisnis & Presentasi Profesional',
                'title_en' => 'Professional Business Communication & Presenting',
                'description' => 'Pelajari teknik menyusun email eksekutif, negosiasi win-win, dan presentasi ide teknologi secara meyakinkan kepada pemangku kepentingan.',
                'description_en' => 'Learn how to write executive emails, negotiate win-win outcomes, and pitch technical ideas persuasively to stakeholders.',
                'instructor_name' => 'Naufal Hakim',
                'instructor_title' => 'Corporate Communication Mentor',
                'instructor_title_en' => 'Corporate Communication Mentor',
                'level' => 'intermediate',
                'duration_hours' => 5,
                'thumbnail_theme' => 'violet',
                'rating' => 4.7,
                'students_count' => 590,
                'is_featured' => false,
                'video_id' => 'HAnw168huqA',
                'modules' => [
                    [
                        'title' => 'Komunikasi Tertulis Efektif',
                        'title_en' => 'Effective Written Communication',
                        'lessons' => [
                            ['Struktur Email Bisnis dengan Prinsip BLUF', 'Structuring Business Emails with BLUF', 11, 'Menempatkan kesimpulan atau permintaan utama di paragraf pertama (Bottom Line Up Front) agar pesan langsung dipahami.', 'Put the main takeaway or request first (Bottom Line Up Front) so busy readers act faster.'],
                            ['Merangkum Notulensi Rapat & Action Items', 'Summarizing Meeting Notes & Action Items', 12, 'Mencatat keputusan rapat, penanggung jawab (PIC), dan tenggat waktu secara ringkas.', 'Capture decisions, owners, and deadlines clearly after every meeting.'],
                        ],
                    ],
                    [
                        'title' => 'Presentasi & Storytelling Data',
                        'title_en' => 'Presenting & Data Storytelling',
                        'lessons' => [
                            ['Menyusun Slide Bersih Tanpa Teks Berlebihan', 'Designing Clean Slides Without Clutter', 14, 'Menghindari paragraf penuh di slide dan memakai satu pesan utama per tampilan.', 'Avoid dense paragraphs on slides and focus on one clear takeaway per slide.'],
                            ['Menangani Tanya Jawab dengan Tenang', 'Handling Q&A Sessions Confidently', 13, 'Teknik mendengarkan aktif, mengklarifikasi pertanyaan sulit, dan menjawab terstruktur.', 'Practice active listening, clarify tough questions, and respond with structure.'],
                        ],
                    ],
                ],
                'questions' => [
                    ['Apa arti prinsip komunikasi BLUF?', 'What does the BLUF communication principle stand for?', ['Build Long User Flows', 'Bottom Line Up Front', 'Basic Layout User Form', 'Best Language Under Focus'], ['Build Long User Flows', 'Bottom Line Up Front', 'Basic Layout User Form', 'Best Language Under Focus'], 1, 'BLUF menempatkan inti pesan di bagian paling awal.', 'BLUF places the key conclusion or request right at the start.'],
                    ['Mengapa notulensi rapat harus mencantumkan PIC dan tenggat waktu?', 'Why should meeting notes list an owner and deadline?', ['Agar tindak lanjut jelas akuntabilitasnya', 'Untuk memperpanjang dokumen', 'Agar rapat diulang terus', 'Supaya tidak ada keputusan'], ['To ensure clear accountability for follow-ups', 'To make documents longer', 'To repeat meetings', 'To avoid decisions'], 0, 'PIC dan deadline memastikan tugas benar-benar dieksekusi.', 'Clear owners and deadlines turn discussions into action.'],
                    ['Kebiasaan terbaik saat merancang slide presentasi adalah...', 'A best practice when designing presentation slides is...', ['Menaruh seluruh naskah di satu slide', 'Satu ide utama per slide dengan visual pendukung', 'Memakai 6 jenis font berbeda', 'Menghilangkan kontras warna'], ['Putting the entire script on one slide', 'One main idea per slide with supporting visuals', 'Using 6 different fonts', 'Removing color contrast'], 1, 'Slide yang ringkas membantu audiens tetap fokus pada pembicara.', 'Concise slides keep the audience focused on your message.'],
                    ['Langkah pertama saat menerima pertanyaan sulit di sesi tanya jawab adalah...', 'The first step when receiving a tough question during Q&A is...', ['Memotong pembicaraan penanya', 'Mendengarkan penuh lalu mengonfirmasi inti pertanyaan', 'Langsung meninggalkan ruangan', 'Mengabaikan penanya'], ['Interrupt the questioner', 'Listen fully and confirm the core question', 'Leave the room', 'Ignore the questioner'], 1, 'Mendengarkan aktif menunjukkan profesionalisme dan mencegah salah paham.', 'Active listening shows professionalism and prevents misunderstandings.'],
                    ['Dalam komunikasi profesional, nada tulisan yang tepat saat menyampaikan koreksi adalah...', 'In professional communication, the right tone for sharing feedback is...', ['Sarkastik', 'Objektif, sopan, dan berorientasi solusi', 'Agresif', 'Tidak jelas'], ['Sarcastic', 'Objective, polite, and solution-oriented', 'Aggressive', 'Vague'], 1, 'Fokus pada perbaikan membantu menjaga hubungan kerja.', 'Solution-oriented feedback preserves trust and moves work forward.'],
                ],
            ],
        ];

        $seededCourses = [];
        foreach ($coursesSpec as $spec) {
            $category = $categories[$spec['category']];
            $course = Course::updateOrCreate(
                ['slug' => $spec['slug']],
                [
                    'category_id' => $category->id,
                    'title' => $spec['title'],
                    'title_en' => $spec['title_en'],
                    'description' => $spec['description'],
                    'description_en' => $spec['description_en'],
                    'instructor_name' => $spec['instructor_name'],
                    'instructor_title' => $spec['instructor_title'],
                    'instructor_title_en' => $spec['instructor_title_en'],
                    'level' => $spec['level'],
                    'duration_hours' => $spec['duration_hours'],
                    'thumbnail_theme' => $spec['thumbnail_theme'],
                    'rating' => $spec['rating'],
                    'students_count' => $spec['students_count'],
                    'is_featured' => $spec['is_featured'],
                    'is_published' => true,
                ]
            );

            if ($course->modules()->count() === 0) {
                $mOrder = 1;
                foreach ($spec['modules'] as $mData) {
                    $module = Module::create([
                        'course_id' => $course->id,
                        'title' => $mData['title'],
                        'title_en' => $mData['title_en'],
                        'sort_order' => $mOrder++,
                    ]);

                    $lOrder = 1;
                    foreach ($mData['lessons'] as $lData) {
                        [$tId, $tEn, $mins, $bodyId, $bodyEn] = $lData;
                        Lesson::create([
                            'module_id' => $module->id,
                            'title' => $tId,
                            'title_en' => $tEn,
                            'slug' => Str::slug($tEn) . '-' . $lOrder,
                            'content' => "<p>{$bodyId}</p><h4>Poin Kunci Pembelajaran</h4><ul><li>Pahami konsep inti melalui praktik bertahap dan contoh nyata.</li><li>Catat poin penting di panel catatan pribadi untuk tinjauan cepat.</li><li>Selesaikan seluruh materi di modul ini sebelum mengikuti kuis evaluasi.</li></ul>",
                            'content_en' => "<p>{$bodyEn}</p><h4>Key Learning Takeaways</h4><ul><li>Grasp core concepts through hands-on steps and practical examples.</li><li>Save key notes in your personal notepad for quick review.</li><li>Complete every lesson in this module before taking the evaluation quiz.</li></ul>",
                            'video_url' => 'https://www.youtube.com/watch?v=' . $spec['video_id'],
                            'duration_minutes' => $mins,
                            'xp_reward' => 25,
                            'sort_order' => $lOrder++,
                        ]);
                    }
                }

                $quiz = Quiz::create([
                    'course_id' => $course->id,
                    'title' => 'Kuis Evaluasi: ' . $spec['title'],
                    'title_en' => 'Evaluation Quiz: ' . $spec['title_en'],
                    'description' => 'Uji pemahamanmu dari seluruh materi pada kursus ini. Nilai kelulusan minimal 70%.',
                    'description_en' => 'Test your understanding of all lessons in this course. Minimum passing score is 70%.',
                    'time_limit_minutes' => 10,
                    'passing_score' => 70,
                    'xp_reward' => 100,
                ]);

                $qOrder = 1;
                foreach ($spec['questions'] as $qData) {
                    [$qId, $qEn, $optsId, $optsEn, $correctIdx, $expId, $expEn] = $qData;
                    QuizQuestion::create([
                        'quiz_id' => $quiz->id,
                        'question' => $qId,
                        'question_en' => $qEn,
                        'options' => $optsId,
                        'options_en' => $optsEn,
                        'correct_index' => $correctIdx,
                        'explanation' => $expId,
                        'explanation_en' => $expEn,
                        'sort_order' => $qOrder++,
                    ]);
                }
            }

            $seededCourses[$spec['slug']] = $course;
        }

        $webCourse = $seededCourses['dasar-pengembangan-web-modern'];
        $uiCourse = $seededCourses['fundamental-desain-ui-ux'];
        $pyCourse = $seededCourses['python-untuk-pemula-dan-data'];

        if (!Enrollment::where('user_id', $siswa->id)->where('course_id', $webCourse->id)->exists()) {
            Enrollment::create([
                'user_id' => $siswa->id,
                'course_id' => $webCourse->id,
                'progress_percent' => 100,
                'completed_at' => now()->subDays(2),
            ]);
            foreach ($webCourse->lessons as $lesson) {
                LessonProgress::create([
                    'user_id' => $siswa->id,
                    'lesson_id' => $lesson->id,
                    'is_completed' => true,
                    'note' => 'Catatan penting: gunakan tag semantik dan CSS Grid untuk layout responsif.',
                    'completed_at' => now()->subDays(2),
                ]);
            }
            if ($webCourse->quiz) {
                QuizAttempt::create([
                    'quiz_id' => $webCourse->quiz->id,
                    'user_id' => $siswa->id,
                    'score' => 100,
                    'correct_count' => 5,
                    'total_questions' => 5,
                    'passed' => true,
                    'answers' => [1, 1, 1, 2, 1],
                    'duration_seconds' => 142,
                ]);
            }
            Certificate::create([
                'user_id' => $siswa->id,
                'course_id' => $webCourse->id,
                'certificate_code' => 'SKU-2026-WEB01',
                'issued_at' => now()->subDays(2),
            ]);
        }

        if (!Enrollment::where('user_id', $siswa->id)->where('course_id', $uiCourse->id)->exists()) {
            $uiLessons = $uiCourse->lessons()->get();
            $half = max(1, (int) floor($uiLessons->count() / 2));
            Enrollment::create([
                'user_id' => $siswa->id,
                'course_id' => $uiCourse->id,
                'progress_percent' => (int) round(($half / max(1, $uiLessons->count())) * 100),
            ]);
            foreach ($uiLessons->take($half) as $lesson) {
                LessonProgress::create([
                    'user_id' => $siswa->id,
                    'lesson_id' => $lesson->id,
                    'is_completed' => true,
                    'completed_at' => now()->subDay(),
                ]);
            }
        }

        Bookmark::firstOrCreate(['user_id' => $siswa->id, 'course_id' => $pyCourse->id]);

        $siswa->badges()->syncWithoutDetaching([
            $badges['first-step']->id => ['awarded_at' => now()->subDays(5)],
            $badges['fast-learner']->id => ['awarded_at' => now()->subDays(3)],
            $badges['quiz-master']->id => ['awarded_at' => now()->subDays(2)],
        ]);

        if (Review::count() === 0) {
            Review::create(['user_id' => $siswa->id, 'course_id' => $webCourse->id, 'rating' => 5, 'comment' => 'Materinya terstruktur sangat rapi, kuis interaktifnya langsung memberi penjelasan!', 'is_approved' => true]);
            Review::create(['user_id' => $peerUsers[0]->id, 'course_id' => $webCourse->id, 'rating' => 5, 'comment' => 'Cocok sekali untuk pemula yang ingin paham Flexbox, Grid, dan Fetch API.', 'is_approved' => true]);
            Review::create(['user_id' => $peerUsers[1]->id, 'course_id' => $uiCourse->id, 'rating' => 5, 'comment' => 'Penjelasan 8pt grid dan aksesibilitas kontras sangat membantu proyek kuliah saya.', 'is_approved' => true]);
            Review::create(['user_id' => $peerUsers[2]->id, 'course_id' => $pyCourse->id, 'rating' => 5, 'comment' => 'Contoh pengolahan CSV-nya langsung bisa dipraktikkan.', 'is_approved' => true]);
        }

        if (Discussion::count() === 0) {
            $d1 = Discussion::create([
                'course_id' => $webCourse->id,
                'user_id' => $siswa->id,
                'title' => 'Kapan sebaiknya memilih CSS Grid dibanding Flexbox?',
                'body' => 'Saya masih sering bingung menentukan kapan memakai Flexbox dan kapan memakai Grid pada halaman kartu kursus.',
                'is_resolved' => true,
            ]);
            Discussion::create([
                'course_id' => $webCourse->id,
                'user_id' => $admin->id,
                'parent_id' => $d1->id,
                'body' => 'Gunakan Flexbox untuk tata letak 1 dimensi (baris atau kolom tunggal seperti navbar), dan CSS Grid untuk tata letak 2 dimensi (baris sekaligus kolom seperti galeri kartu).',
            ]);
            Discussion::create([
                'course_id' => $uiCourse->id,
                'user_id' => $peerUsers[1]->id,
                'title' => 'Alat cek rasio kontras warna yang direkomendasikan?',
                'body' => 'Apakah ada tool cepat untuk mengecek kontras teks agar memenuhi standar WCAG AA?',
                'is_resolved' => false,
            ]);
        }
    }
}
