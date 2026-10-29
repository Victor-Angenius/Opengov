<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OpenGov - Pelaporan dan Edukasi Layanan Publik</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;600;700&family=Barlow+Semi+Condensed:wght@700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/tema.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="sticky top-0 z-50"><div class="wadah menu">
        <span class="text-2xl font-bold">OpenGov</span>
        <div>
            <a href="{{ route('education') }}">Edukasi</a>
            <a href="{{ route('service-guide') }}">Panduan Layanan</a>
            @auth
                <a href="{{ url('/dashboard') }}">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Logout</button></form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </div></nav>

    <header class="utama"><div class="wadah">
        <div>
            <h1>Ada yang rusak di sekitarmu? Laporkan.</h1>
            <p>Jalan berlubang, sampah menumpuk, atau masalah layanan lain. Kirim laporan beserta lokasi dan foto, lalu pantau statusnya.</p>
            @auth
                <a class="tombol" href="{{ route('reports.create') }}">Buat laporan</a>
            @else
                <a class="tombol" href="{{ route('register') }}">Daftar dan lapor</a>
            @endauth
            <a class="tombol garis" href="{{ route('service-guide') }}">Lihat panduan</a>
        </div>
        <div class="rute">
            <h2>Perjalanan laporanmu</h2>
            <ol>
            <li><b>Kamu mengirim laporan</b>Judul, kategori, lokasi, dan bukti pendukung.</li>
            <li><b>Menunggu</b>Laporan tercatat dan menunggu ditangani.</li>
            <li><b>Diproses</b>Pengelola layanan menindaklanjuti.</li>
            <li><b>Selesai</b>Status ditutup beserta waktu penyelesaiannya.</li>
            </ol>
        </div>
    </div></header>

    <section class="wadah pintu">
        <a href="{{ route('login') }}"><h2>Lapor dan pantau</h2><p>Masuk untuk mengirim aduan dan melihat perkembangannya.</p><span>Masuk ke akun</span></a>
        <a href="{{ route('service-guide') }}"><h2>Panduan layanan</h2><p>Pahami alur umum dan kanal yang tepat sebelum mengurus kebutuhan.</p><span>Buka panduan</span></a>
        <a href="{{ route('education') }}"><h2>Edukasi warga</h2><p>Pelajari hak warga dan cara menyampaikan aduan secara efektif.</p><span>Mulai belajar</span></a>
    </section>

    <section class="peran"><div class="wadah">
        <div><h2>Untuk warga</h2><p>Lebih mudah menyusun laporan dan tahu harus mulai dari mana.</p></div>
        <div><h2>Untuk pengelola layanan</h2><p>Masukan yang datang lebih jelas, sehingga tindak lanjut lebih teratur.</p></div>
    </div></section>

    <footer class="kaki"><div class="wadah">&copy; 2026 OpenGov. Built by Equabi.</div></footer>
</body>
</html>
