<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Ayu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

    <body class="bg-gray-100 scroll-smooth">

    <!-- Navbar -->
      <nav id="navbar" class="bg-blue-700 text-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">

            <h1 class="text-2xl font-bold">Portfolio</h1>

            <ul class="flex space-x-6 items-center">
                <li><a href="#home" class="hover:text-yellow-300">Home</a></li>
                <li><a href="#about" class="hover:text-yellow-300">About</a></li>
                <li><a href="#skills" class="hover:text-yellow-300">Skills</a></li>
                <li><a href="#experience" class="hover:text-yellow-300">Experience</a></li>
                <li><a href="#projects" class="hover:text-yellow-300">Projects</a></li>
                <li><a href="#contact" class="hover:text-yellow-300">Contact</a></li>

                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button
                            type="submit"
                            class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg">
                            Logout
                        </button>
                    </form>
                </li>
            </ul>

        </div>
    </nav>
    
    
    <!-- Profil -->
         <section id="home" class="bg-blue-300 text-white min-h-[calc(100vh-72px)] flex items-center">
        <div class="container mx-auto px-6 py-12">
        <div class="max-w-3xl"> 

        <div class="container mx-auto px-6">

            <div class="flex flex-col md:flex-row items-center gap-10">

                <!-- Foto -->
                <div>
                    @if(isset($profile) && $profile->photo_profile)
                        <img
                            src="{{ asset('storage/'.$profile->photo_profile) }}"
                            alt="Profile"
                            class="w-64 h-64 rounded-full object-cover border-4 border-white shadow-xl">
                    @else
                        <img
                            src="{{ asset('images/profil.jpeg') }}"
                            alt="Profile"
                            class="w-64 h-64 rounded-full object-cover border-4 border-white shadow-xl">
                    @endif
                </div>

                <!-- Biodata -->
                <div>
                    <h2 class="text-5xl font-bold text-white mt-3 drop-shadow-lg">
                        {{ $profile?->username ?? 'Ayu Nurul Huda' }}
                    </h2>

                    <p class="text-xl text-white mt-3">
                      Web Developer | Laravel Developer
                    </p>
                    </p>

                    <p class="mt-5 text-lg">
                        {{ $profile?->short_bio ?? 'Mahasiswa dan Web Developer yang memiliki minat dalam pengembangan aplikasi berbasis web menggunakan Laravel, PHP, dan MySQL.' }}
                    </p>

                  <div class="mt-5">
    <span class="bg-white text-blue-700 px-4 py-2 rounded-full font-semibold">
        📍 {{ $profile?->location ?? 'Indonesia' }}
    </span>
</div>

<!-- Tombol Hero -->
<div class="mt-8 flex flex-wrap gap-4">

    <a href="#contact"
       class="bg-white text-blue-700 px-6 py-3 rounded-lg font-semibold shadow-lg hover:scale-105 transition duration-300">
        Hubungi Saya
    </a>

    <a href="#projects"
       class="border-2 border-white text-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-700 transition duration-300">
        Lihat Project
    </a>

</div>

    <!-- Statistik -->
    <div class="grid grid-cols-3 gap-4 mt-8">

        <div class="bg-white/20 backdrop-blur-md p-4 rounded-xl text-center">
        <h3 class="text-2xl font-bold">4+</h3>
        <p class="text-sm">Projects</p>
    </div>

    <div class="bg-white/20 backdrop-blur-md p-4 rounded-xl text-center">
        <h3 class="text-2xl font-bold">8+</h3>
        <p class="text-sm">Skills</p>
    </div>

    <div class="bg-white/20 backdrop-blur-md p-4 rounded-xl text-center">
        <h3 class="text-2xl font-bold">1+</h3>
        <p class="text-sm">Years Learning</p>
    </div>

    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- About Me -->
    <section id="about" class="py-12 scroll-mt-24">
        <div class="container mx-auto px-6">

            <h2 class="text-4xl font-bold text-blue-700 mb-6">
                About Me
            </h2>

            <div class="bg-white rounded-xl shadow-lg p-8">

            <p class="text-gray-800 text-lg leading-9 font-medium tracking-wide">
              Halo, saya <span class="font-bold text-blue-600">Ayu Nurul Huda</span>,
              siswi Rekayasa Perangkat Lunak (RPL) di
            <span class="font-bold text-blue-600">SMKN 4 Kota Tasikmalaya</span>.

             Saya memiliki minat dalam pengembangan website menggunakan Laravel,
             PHP, MySQL, dan Tailwind CSS. Saya senang mempelajari teknologi baru
             dan mengembangkan kemampuan melalui berbagai proyek yang saya kerjakan.

            Saat ini saya berfokus untuk menjadi Web Developer yang profesional
            dan terus meningkatkan kemampuan di bidang pengembangan aplikasi berbasis web.
           </p>
                
            </div>
            <div class="grid md:grid-cols-3 gap-6 mt-8">

    <div class="bg-blue-50 p-5 rounded-xl shadow">
        <h3 class="font-bold text-blue-700">🎓 Pendidikan</h3>
        <p class="mt-2">SMK Jurusan Rekayasa Perangkat Lunak</p>
    </div>

    <div class="bg-blue-50 p-5 rounded-xl shadow">
        <h3 class="font-bold text-blue-700">💻 Fokus</h3>
        <p class="mt-2">Web Development & Laravel</p>
    </div>

    <div class="bg-blue-50 p-5 rounded-xl shadow">
        <h3 class="font-bold text-blue-700">🚀 Tujuan</h3>
        <p class="mt-2">Menjadi Full Stack Web Developer</p>
    </div>

    </div>

        </div>
    </section>

    <!-- Skills -->
      
<section id="skills" class="py-20 bg-gray-100">
    <div class="container mx-auto px-6">

        <h2 class="text-4xl font-bold text-blue-600 mb-8 text-center">
            Skills
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

            <div class="bg-orange-500 text-white p-5 rounded-xl shadow text-center">
                <h3 class="font-bold text-lg">HTML</h3>
                <p class="text-sm mt-2">Struktur halaman web</p>
            </div>

            <div class="bg-blue-500 text-white p-5 rounded-xl shadow text-center">
                <h3 class="font-bold text-lg">CSS</h3>
                <p class="text-sm mt-2">Desain dan tampilan website</p>
            </div>

            <div class="bg-yellow-500 text-white p-5 rounded-xl shadow text-center">
                <h3 class="font-bold text-lg">JavaScript</h3>
                <p class="text-sm mt-2">Membuat website interaktif</p>
            </div>

            <div class="bg-purple-500 text-white p-5 rounded-xl shadow text-center">
                <h3 class="font-bold text-lg">PHP</h3>
                <p class="text-sm mt-2">Pemrograman backend</p>
            </div>

            <div class="bg-red-500 text-white p-5 rounded-xl shadow text-center">
                <h3 class="font-bold text-lg">Laravel</h3>
                <p class="text-sm mt-2">Framework PHP</p>
            </div>

            <div class="bg-green-500 text-white p-5 rounded-xl shadow text-center">
                <h3 class="font-bold text-lg">MySQL</h3>
                <p class="text-sm mt-2">Manajemen database</p>
            </div>

            <div class="bg-cyan-500 text-white p-5 rounded-xl shadow text-center">
                <h3 class="font-bold text-lg">Bootstrap</h3>
                <p class="text-sm mt-2">Framework CSS responsif</p>
            </div>

            <div class="bg-indigo-500 text-white p-5 rounded-xl shadow text-center">
                <h3 class="font-bold text-lg">Tailwind CSS</h3>
                <p class="text-sm mt-2">Framework CSS modern</p>
            </div>

        </div>

    </div>
</section>
           
<!-- Experience -->
    <!-- Experience -->
<section id="experience" class="py-20 bg-white">
    <div class="container mx-auto px-6">

        <h2 class="text-4xl font-bold text-blue-600 mb-8 text-center">
            Experience
        </h2>

        <div class="bg-gray-100 p-6 rounded-xl shadow-lg">

            <h3 class="text-2xl font-bold text-gray-800">
                Proyek Sekolah Rekayasa Perangkat Lunak (RPL)
            </h3>

            <p class="text-blue-600 font-semibold mt-2">
                2025 - 2026
            </p>

            <p class="text-gray-700 mt-4 leading-relaxed">
                 Selama menempuh pendidikan di jurusan Rekayasa Perangkat Lunak (RPL),
                saya telah mengerjakan berbagai proyek pengembangan aplikasi berbasis web
                sebagai sarana untuk meningkatkan kemampuan pemrograman dan pemecahan masalah.
                Proyek yang dikerjakan meliputi pembuatan website portfolio pribadi,
                sistem informasi sederhana, aplikasi pengelolaan data, serta sistem
                berbasis database menggunakan Laravel dan MySQL.
            </p>

            <p class="text-gray-700 mt-4 leading-relaxed">
                Melalui proyek-proyek tersebut saya belajar mengenai analisis kebutuhan,
                perancangan antarmuka pengguna (UI), pembuatan database, pengembangan
                fitur aplikasi, serta pengujian sistem agar aplikasi dapat berjalan
                dengan baik. Pengalaman ini membantu saya memahami proses pengembangan
                perangkat lunak secara lebih terstruktur dan profesional.
            </p>

        </div>

    </div>
</section>
      <!-- Project -->
        
<section id="projects" class="py-20 bg-gray-100">
    <div class="container mx-auto px-6">

        <h2 class="text-4xl font-bold text-blue-600 mb-8 text-center">
            Projects
        </h2>

        <div class="grid md:grid-cols-2 gap-8">

            <!-- Project 1 -->
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <h3 class="text-2xl font-bold text-gray-800">
                    Website Portfolio Pribadi
                </h3>

                <p class="text-gray-600 mt-3">
                    Website portfolio yang dibuat menggunakan Laravel dan Tailwind CSS
                    untuk menampilkan profil, keterampilan, pengalaman, proyek, dan
                    informasi kontak secara responsif dan menarik.
                </p>

                <p class="mt-4 text-blue-600 font-semibold">
                    Teknologi: Laravel, PHP, MySQL, Tailwind CSS
                </p>
            </div>

            <!-- Project 2 -->
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <h3 class="text-2xl font-bold text-gray-800">
                    Sistem Informasi Penjualan
                </h3>

                <p class="text-gray-600 mt-3">
                    Aplikasi berbasis web untuk mengelola data produk, transaksi
                    penjualan, stok barang, dan laporan penjualan sehingga proses
                    pengelolaan data menjadi lebih cepat dan efisien.
                </p>

                <p class="mt-4 text-blue-600 font-semibold">
                    Teknologi: Laravel, PHP, MySQL, Bootstrap
                </p>
            </div>

            <!-- Project 3 -->
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <h3 class="text-2xl font-bold text-gray-800">
                    Sistem Manajemen Data Siswa
                </h3>

                <p class="text-gray-600 mt-3">
                    Sistem yang digunakan untuk mengelola data siswa, pencarian data,
                    serta penyimpanan informasi secara terstruktur menggunakan database.
                </p>

                <p class="mt-4 text-blue-600 font-semibold">
                    Teknologi: PHP, MySQL, HTML, CSS
                </p>
            </div>

            <!-- Project 4 -->
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <h3 class="text-2xl font-bold text-gray-800">
                    Aplikasi Pengelolaan Kontak
                </h3>

                <p class="text-gray-600 mt-3">
                    Aplikasi sederhana untuk menambah, mengubah, menghapus, dan
                    menampilkan data kontak dengan antarmuka yang mudah digunakan.
                </p>

                <p class="mt-4 text-blue-600 font-semibold">
                    Teknologi: Laravel, MySQL
                </p>
            </div>

        </div>

    </div>
</section>
</section>
    
       
       <!-- Contact -->
<section id="contact" class="py-20 bg-white">
    <div class="container mx-auto px-6">

        <h2 class="text-4xl font-bold text-blue-600 mb-8 text-center">
            Contact
        </h2>

       <div class="grid md:grid-cols-2 gap-4 max-w-4xl mx-auto">

    <!-- Phone -->
    <div class="bg-blue-50 p-5 rounded-xl shadow">
        <h3 class="font-bold text-lg mb-2">📞 WhatsApp</h3>
        <a href="https://wa.me/62889509793476"
           target="_blank"
           class="text-blue-600 hover:underline">
            0895-0979-3476
        </a>
        
    </div>

    <!-- Email -->
    <div class="bg-blue-50 p-5 rounded-xl shadow">
        <h3 class="font-bold text-lg mb-2">✉️ Email</h3>
         <a href="mailto:ayu@gmail.com"
           target="_blank"
           class="text-blue-600 hover:underline">
            ayu@gmail.com
        </a>
    </div>

    <!-- Instagram -->
    <div class="bg-blue-50 p-5 rounded-xl shadow">
        <h3 class="font-bold text-lg mb-2">📷 Instagram</h3>
        <a href="https://instagram.com/park_cill"
           target="_blank"
           class="text-blue-600 hover:underline">
            @park_cill
        </a>
    </div>

    <!-- Address -->
    <div class="bg-blue-50 p-5 rounded-xl shadow">
        <h3 class="font-bold text-lg mb-2">📍 Address</h3>
          <a href="https://maps.google.com/?q=SMKN+4+Tasikmalaya"
       target="_blank"
       class="text-blue-600 font-medium hover:underline">
        SMKN 4 Kota Tasikmalaya
    </a>
    </div>

    <!-- GitHub -->
    <div class="bg-blue-50 p-5 rounded-xl shadow md:col-span-2">
        <h3 class="font-bold text-lg mb-2">💻 GitHub</h3>
         <a href="https://github.com/ayuuu309"
       target="_blank"
       class="text-blue-600 font-medium hover:underline">
        github.com/ayuuu309
    </a>
</div>

</div>

<!-- Tombol Email -->
<div class="mt-8 text-center">
    <a href="mailto:ayu@gmail.com"
       class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
        Kirim Email
    </a>
</div>
        </div>

    </div>
</section>

    <!-- Footer -->
    <footer class="bg-blue-700 text-white text-center py-5">
        <p>
            © 2026 Portfolio Ayu Nurul Huda
        </p>
    </footer>

</body>
</html>