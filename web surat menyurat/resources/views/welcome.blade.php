<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gampong Rambong - Layanan Surat</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Poppins untuk tampilan yang bersih dan mudah dibaca -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        /* Efek Glassmorphism Kustom */
        .glass {
            background: rgba(253, 251, 247, 0.25); /* Tint krem transparan */
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.1);
        }
        .glass-green {
            background: rgba(26, 77, 46, 0.4); /* Hijau tua transparan */
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body class="relative min-h-screen overflow-x-hidden">

    <!-- Background Gambar Jalan Desa -->
    <!-- GANTI URL DI BAWAH INI DENGAN GAMBAR ASLI DESA LO NANTI -->
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1596422846543-75c6fc197f07?q=80&w=2000&auto=format&fit=crop" 
             alt="Jalan Desa Gampong Rambong" 
             class="w-full h-full object-cover">
        <!-- Overlay gelap tipis agar teks tetap terbaca jelas -->
        <div class="absolute inset-0 bg-black/20"></div>
    </div>

    <!-- Konten Utama -->
    <div class="relative z-10 flex flex-col min-h-screen px-4 sm:px-8 py-6">

        <!-- Header / Navigasi Atas (Satu Bar Glass Nyambung) -->
        <header class="w-full max-w-5xl mx-auto">
            <div class="glass rounded-full px-6 py-3 flex items-center justify-between">
                
                <!-- Logo R di Pojok Kiri -->
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-[#1a4d2e] text-white rounded-full flex items-center justify-center text-2xl font-bold shadow-lg border-2 border-white/30">
                        R
                    </div>
                </div>

                <!-- Menu Navigasi di Pojok Kanan -->
                <nav class="flex items-center gap-6 sm:gap-10">
                    <a href="#" class="text-[#1a4d2e] font-semibold text-lg hover:text-[#11331e] transition">Beranda</a>
                    <a href="#" class="text-[#1a4d2e] font-semibold text-lg hover:text-[#11331e] transition">Cara Urus Surat</a>
                    <a href="#" class="text-[#1a4d2e] font-semibold text-lg hover:text-[#11331e] transition">Login</a>
                </nav>

            </div>
        </header>

        <!-- Bagian Tengah (Hero Section) -->
        <main class="flex-grow flex flex-col items-center justify-center mt-10 sm:mt-16 gap-12">
            
            <!-- Tombol Utama: AJUKAN SURAT -->
            <div class="text-center">
                <a href="#" class="glass-green text-white text-3xl sm:text-4xl font-bold py-6 px-16 rounded-2xl shadow-2xl hover:scale-105 hover:bg-[#1a4d2e]/60 transition-all duration-300 inline-block tracking-wide">
                    AJUKAN SURAT
                </a>
            </div>

            <!-- Tiga Kartu Menu di Bawah -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8 w-full max-w-5xl mt-4">
                
                <!-- Kartu 1: Syarat Surat -->
                <a href="#" class="glass rounded-2xl p-6 sm:p-8 flex flex-col items-center justify-center gap-4 hover:scale-105 transition-all duration-300 cursor-pointer group">
                    <div class="text-[#1a4d2e] group-hover:scale-110 transition-transform">
                        <!-- Ikon Dokumen -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-[#1a4d2e] text-2xl font-bold text-center">Syarat Surat</h3>
                </a>

                <!-- Kartu 2: Cek Status Surat -->
                <a href="#" class="glass rounded-2xl p-6 sm:p-8 flex flex-col items-center justify-center gap-4 hover:scale-105 transition-all duration-300 cursor-pointer group">
                    <div class="text-[#1a4d2e] group-hover:scale-110 transition-transform">
                        <!-- Ikon Kaca Pembesar / Cek -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <h3 class="text-[#1a4d2e] text-2xl font-bold text-center">Cek Status Surat</h3>
                </a>

                <!-- Kartu 3: Kontak Desa -->
                <a href="#" class="glass rounded-2xl p-6 sm:p-8 flex flex-col items-center justify-center gap-4 hover:scale-105 transition-all duration-300 cursor-pointer group">
                    <div class="text-[#1a4d2e] group-hover:scale-110 transition-transform flex gap-2">
                        <!-- Ikon Telepon & Rumah -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </div>
                    <h3 class="text-[#1a4d2e] text-2xl font-bold text-center">Kontak Desa</h3>
                </a>

            </div>
        </main>

        <!-- Footer Simpel -->
        <footer class="text-center mt-12 pb-4">
            <p class="text-white/80 text-sm font-medium drop-shadow-md">© 2026 Pemerintah Gampong Rambong. Melayani dengan Sepenuh Hati.</p>
        </footer>

    </div>

</body>
</html>