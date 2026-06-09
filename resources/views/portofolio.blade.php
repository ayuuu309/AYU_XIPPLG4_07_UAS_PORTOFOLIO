
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Ayu Nurul Huda</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 scroll-smooth">

<!-- Navbar -->
<nav class="bg-slate-900 text-white sticky top-0 z-50 shadow-lg">
    <div class="container mx-auto px-6 py-4 flex justify-between">
        <h1 class="text-2xl font-bold">Portfolio</h1>

        <ul class="flex gap-6">
            <li><a href="#home" class="hover:text-yellow-300">Home</a></li>
            <li><a href="#about" class="hover:text-yellow-300">About</a></li>
            <li><a href="#skills" class="hover:text-yellow-300">Skills</a></li>
            <li><a href="#experience" class="hover:text-yellow-300">Experience</a></li>
            <li><a href="#projects" class="hover:text-yellow-300">Projects</a></li>
            <li><a href="#contact" class="hover:text-yellow-300">Contact</a></li>
        </ul>
    </div>
</nav>

<!-- Home -->
<section id="home"
class="bg-gradient-to-br from-sky-500 via-blue-600 to-indigo-700 text-white min-h-screen flex items-center">

    <div class="container mx-auto px-6">
        <div class="flex flex-col md:flex-row items-center gap-10">

            <img src="{{ asset('images/profil.jpeg') }}"
                 class="w-64 h-64 rounded-full border-4 border-white object-cover">

            <div>
                <h2 class="text-5xl font-bold">
                    Selamat Datang di Portfolio Saya
                </h2>

                <h3 class="text-3xl font-semibold mt-4">
                    Ayu Nurul Huda
                </h3>

                <p class="text-xl mt-3">
                    Web Developer | Laravel Developer
                </p>

                <p class="mt-5 text-lg leading-8 max-w-2xl">
                    Halo dan terima kasih telah mengunjungi website portfolio saya.
                    Saya merupakan siswi Rekayasa Perangkat Lunak di
                    SMKN 4 Kota Tasikmalaya yang memiliki minat dalam
                    pengembangan website dan teknologi informasi.
                </p>

                <div class="mt-6 flex gap-4">
                    <a href="#about"
                       class="bg-white text-blue-700 px-6 py-3 rounded-lg font-semibold">
                        Tentang Saya
                    </a>

                    <a href="#projects"
                       class="border-2 border-white px-6 py-3 rounded-lg">
                        Lihat Project
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>
   

<!-- About -->
<section id="about" class="py-20 bg-white">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl font-bold text-blue-600 mb-8">About Me</h2>

        <div class="bg-white shadow-lg rounded-xl p-8">
            <p class="text-lg leading-9">
                Halo, saya Ayu Nurul Huda, siswi Rekayasa Perangkat Lunak (RPL)
                di SMKN 4 Kota Tasikmalaya. Saya memiliki ketertarikan dalam
                pengembangan website menggunakan HTML, CSS, JavaScript, PHP,
                MySQL, Laravel, dan Tailwind CSS.
            </p>
        </div>
    </div>
</section>

<!-- Skills -->
<section id="skills" class="py-20 bg-gray-100">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl font-bold text-center text-blue-600 mb-8">
            Skills
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="bg-orange-500 text-white p-5 rounded-xl text-center">HTML</div>
            <div class="bg-blue-500 text-white p-5 rounded-xl text-center">CSS</div>
            <div class="bg-yellow-500 text-white p-5 rounded-xl text-center">JavaScript</div>
            <div class="bg-purple-500 text-white p-5 rounded-xl text-center">PHP</div>
            <div class="bg-red-500 text-white p-5 rounded-xl text-center">Laravel</div>
            <div class="bg-green-500 text-white p-5 rounded-xl text-center">MySQL</div>
            <div class="bg-cyan-500 text-white p-5 rounded-xl text-center">Bootstrap</div>
            <div class="bg-indigo-500 text-white p-5 rounded-xl text-center">Tailwind CSS</div>
        </div>
    </div>
</section>

<!-- Experience -->
<section id="experience" class="py-20 bg-white">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl font-bold text-center text-blue-600 mb-8">
            Experience
        </h2>

        <div class="bg-gray-100 p-8 rounded-xl shadow">
            Pengalaman mengerjakan berbagai proyek sekolah berbasis web
            menggunakan Laravel, PHP, dan MySQL selama menempuh pendidikan
            di jurusan Rekayasa Perangkat Lunak.
        </div>
    </div>
</section>

<!-- Projects -->
<section id="projects" class="py-20 bg-gray-100">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl font-bold text-center text-blue-600 mb-8">
            Projects
        </h2>

        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-xl shadow">
                Website Portfolio Pribadi
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                Sistem Informasi Penjualan
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                Sistem Data Siswa
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                Aplikasi Pengelolaan Kontak
            </div>
        </div>
    </div>
</section>

<!-- Contact -->
<section id="contact" class="py-20 bg-white">
    <div class="container mx-auto px-6">

        <h2 class="text-4xl font-bold text-center text-blue-600 mb-8">
            Contact
        </h2>

        <div class="grid md:grid-cols-2 gap-6 max-w-4xl mx-auto">

            <a href="https://wa.me/6289509793476" target="_blank"
               class="bg-blue-50 p-5 rounded-xl shadow">
                📞 WhatsApp
            </a>

            <a href="mailto:ayu@gmail.com"
               class="bg-blue-50 p-5 rounded-xl shadow">
                ✉️ Email
            </a>

            <a href="https://instagram.com/park_cill" target="_blank"
               class="bg-blue-50 p-5 rounded-xl shadow">
                📷 Instagram
            </a>

            <a href="https://github.com/ayuuu309" target="_blank"
               class="bg-blue-50 p-5 rounded-xl shadow">
                💻 GitHub
            </a>

        </div>
    </div>
</section>

<footer class="bg-slate-900 text-white text-center py-5">
    © 2026 Portfolio Ayu Nurul Huda
</footer>

</body>
</html>

