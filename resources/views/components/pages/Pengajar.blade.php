<x-GlobalLayout :title="$title ?? ''">
    <x-Hero :title="$title ?? ''" />
    <div class="container">
        <div class="container section-title" data-aos="fade-up">
            <span>{{ $title }}<br></span>
            <h2>{{ $title }}</h2>
        </div><!-- End Section Title -->
        <p style="display: flex; align-items: center; justify-content: space-between; ">
            Tenaga pendidik dan Staff Pengajar merupakan Asatidz Mutakhorrijin dan lulusan Pondok Pesantren Salafiyyah
            dan Mua’dalah (Mua’llimin) serta perguruan tinggi dan luar negeri. Diantaranya yaitu,<br><br>
            1. Tenaga Pendidik Madrasah Qur’aniyyah adalah alumni Pesantren Qur’an (Tahfidz) yang terdiri dari : PPSQ
            Asy-Syadzili 1, PPSQ Asy-Syadzili 3, PPSQ Asy-Syadzili 4, dan PP Madrasatul Qur’an Jombang. <br>
            2. Tenaga Pendidik Madrsah Diniyyah adalah alumni Pesantren Salafiyyah yang terdiri dari : Ponpes Al-Falah
            Ploso, Ponpes Al-Anwar Sarang, Ponpes Maqbul, Ponpes Besuk dan Ponpes Sidogiri. <br>
            3. Tenaga Pendidik Bahasa Arab adalah Alumni atau Lulusan peguruan tinggi dan pesantren yang terdiri dari :
            Perguruan tinggi UIN Maulana Malik Ibrohim, Universitas Al-Ahqaf Yaman, Ponpes Darussa’adah Al-Islamiyyah,
            Ponpes Daruttauhid, ponpes TMI Al-Amien.
        </p>
    </div>
</x-GlobalLayout>
