<x-GlobalLayout :title="$title ?? ''">
    <x-Hero :title="$title ?? ''" />
    <div class="container">
        <div class="container section-title" data-aos="fade-up">
            <span>{{ $title }}<br></span>
            <h2>{{ $title }}</h2>
        </div><!-- End Section Title -->
        <h3>I. Harian</h3>
        <table border="1">
            <thead>
                <tr>
                    <th>WAKTU</th>
                    <th>JENIS KEGIATAN</th>
                    <th>KETERANGAN</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>03.00 - 04.15 WIB</td>
                    <td>Bangun Tidur, Qiyamul-lail dan Mujahadah.</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td>04.15 - 05.10 WIB</td>
                    <td>Sholat Subuh Berjama’ah, Dzikir Bersama.</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td>05.10 - 06.00 WIB</td>
                    <td>Kegiatan Madrasah Qur’aniyyah</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td>06.00 - 07.00 WIB</td>
                    <td>Makan Pagi, Persiapan Sekolah.</td>
                    <td>Santri Formal</td>
                </tr>
                <tr>
                    <td>06.30 – 07.30 WIB</td>
                    <td>Sholat Dhuha dan Kajian Tibyan dan Tafsir Showi.</td>
                    <td>Santri Non Formal</td>
                </tr>
                <tr>
                    <td>07.00 - 08.30 WIB</td>
                    <td>Kegiatan Madrasah Qur’aniyyah</td>
                    <td>Santri Formal</td>
                </tr>
                <tr>
                    <td>08.00 - 09.00 WIB</td>
                    <td>Makan Pagi, Istirahat.</td>
                    <td>Santri Non Formal</td>
                </tr>
                <tr>
                    <td>09.00 – 12.00 WIB</td>
                    <td>Sekolah</td>
                    <td>Santri Formal</td>
                </tr>
                <tr>
                    <td>08.45 - 10.00 WIB</td>
                    <td>Kegiatan Madrasah Qur’aniyyah.</td>
                    <td>Santri Non Formal</td>
                </tr>
                <tr>
                    <td>10.00 - 11.30 WIB</td>
                    <td>Kegiatan Madrasah Diniyah.</td>
                    <td>Santri Non Formal</td>
                </tr>
                <tr>
                    <td>12.00 – 12.30 WIB</td>
                    <td>Sholat Dzuhur Berjama’ah, Dzikir Bersama.</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td>12.30 – 13.00 WIB</td>
                    <td>Hizib Qur’an.</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td>13.00 - 15.00 WIB</td>
                    <td>Istirahat.</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td>15.00 - 16.00 WIB</td>
                    <td>Persiapan Ashar Berjama’ah, Dzikir Bersama.</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td>16.00 - 17.00 WIB</td>
                    <td>Kegiatan Madrasah Qur’aniyyah.</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td>17.00 - 18.00 WIB</td>
                    <td>Makan Sore, Persiapan Shalat Maghrib.</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td>18.00 - 19.30 WIB</td>
                    <td>Sholat Maghrib Berjama’ah, Kegiatan Madrasah Qur’aniyyah.</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td>19.30 - 20.00 WIB</td>
                    <td>Sholat Jama’ah Isya’, Dzikir Bersama.</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td>20.00 – 21.15 WIB</td>
                    <td>Kegiatan Madrasah Diniyyah.</td>
                    <td>Santri Formal</td>
                </tr>
                <tr>
                    <td>22.00 - 03.00 WIB</td>
                    <td>Istirahat.</td>
                    <td>Seluruh Santri</td>
                </tr>
            </tbody>
        </table>

        <h3>II. Mingguan</h3>
        <table border="1">
            <thead>
                <tr>
                    <th>HARI</th>
                    <th>WAKTU</th>
                    <th>JENIS KEGIATAN</th>
                    <th>KETERANGAN</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Ahad</td>
                    <td>Ba’da Dhuha</td>
                    <td>Pengajian Kitab Bidayatul Hidayah</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Pagi</td>
                    <td>Pembelajaran Qira’at Sab’ah dan Asyroh</td>
                    <td>Santri kls 9 – Non Formal</td>
                </tr>
                <tr>
                    <td>Senin</td>
                    <td>Ba’da Isya’</td>
                    <td>Pembelajaran Qira’at Sab’ah dan Asyroh</td>
                    <td>Santri Non Formal</td>
                </tr>
                <tr>
                    <td>Rabu</td>
                    <td>Ba’da Ashar</td>
                    <td>Pengajian Bahasa Arab oleh Habib Ridho Ba’agil</td>
                    <td>Santri SMA/SMK</td>
                </tr>
                <tr>
                    <td>Kamis</td>
                    <td>Ba’da Shubuh</td>
                    <td>Khataman, Pembacaan An-Nasim (Kumpulan Do’a Khotmil Qur’an Karangan Al Habib Ali Zainal Abidin)
                    </td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Ba’da Dhuhur</td>
                    <td>Ektrakurikuler</td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td>Ba’da Maghrib</td>
                    <td>Pembacaan Yasin dan Tahlil</td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td>Ba’da Isya’</td>
                    <td>Pembacaan Sholawat Simtuddurror</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Jum’at</td>
                    <td>Ba’da Shubuh</td>
                    <td>Qiro’at ‘Asyr dan Tanya Jawab Fiqh</td>
                    <td>Santri SMA/SMK dan Non Formal</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td>Tahsin</td>
                    <td>Santri SMP</td>
                </tr>
                <tr>
                    <td>Sabtu</td>
                    <td>Ba’da Mghrib</td>
                    <td>Pengajian Kitab Al-Hikam oleh Habib Muhammad bin Idrus Al Hadad</td>
                    <td>Santri SMA/SMK dan Non Formal</td>
                </tr>
            </tbody>
        </table>

        <h3>III. Bulanan</h3>
        <table border="1">
            <thead>
                <tr>
                    <th>HARI</th>
                    <th>WAKTU</th>
                    <th>JENIS KEGIATAN</th>
                    <th>KETERANGAN</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Ahad Pon</td>
                    <td>08.00 - Selesai</td>
                    <td>Pengajian Kitab Tibyan oleh KH. Abdul Mun’im Syadzili</td>
                    <td>Wali Santri dan Alumni</td>
                </tr>
                <tr>
                    <td>Ahad Pon</td>
                    <td>Setelah Pengajian</td>
                    <td>Sambangan</td>
                    <td>Wali Santri dan Santri</td>
                </tr>
                <tr>
                    <td>Ahad</td>
                    <td>10.00 - Selesai</td>
                    <td>Pengajian Kitab Sifatu Sholatin Nabin oleh Habib Hadi Al Kaff</td>
                    <td>Santri non Formal dan Tenaga Pengajar</td>
                </tr>
                <tr>
                    <td>-</td>
                    <td>1 Bulan Sekali</td>
                    <td>Khataman Hizb Qur’an</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td>-</td>
                    <td>3 Bulan Sekali</td>
                    <td>Khataman Qur’an Dalam Sholat</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td>Kamis Legi</td>
                    <td>Ba’da Isya’</td>
                    <td>Pembacaan Sholawat Dalailul Khoirot</td>
                    <td>Seluruh Santri</td>
                </tr>
            </tbody>
        </table>

        <h3>IV. Tahunan</h3>
        <table border="1">
            <thead>
                <tr>
                    <th>WAKTU</th>
                    <th>JENIS KEGIATAN</th>
                    <th>KETERANGAN</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Bulan Jumadil Awal</td>
                    <td>Haul KH. Ahmad Syadzili Muhdlor</td>
                    <td>Wali Santri dan Santri</td>
                </tr>
                <tr>
                    <td>Tanggal 12 Robi’ul Awal</td>
                    <td>Maulid Nabi Muhammad SAW.</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td>Kondisional</td>
                    <td>Ziaroh Wali 9</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td>Tanggal 10 Dzulhijjah</td>
                    <td>Sholat Idul Adha Dan Qurban</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td>Tanggal 10 Muharrom</td>
                    <td>Puasa Asyura</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td>Tanggal 1-3 Rojab</td>
                    <td>Puasa Rojab</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td>Kondisional</td>
                    <td>Ujian Pertengahan Tahun dan Akhir Tahun</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td>Tanggal 17 Agustus</td>
                    <td>Memperingati Hari Kemerdekaan RI</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td>Tanggal 22 Oktober</td>
                    <td>Memperingati Hari Santri Nasional</td>
                    <td>Seluruh Santri</td>
                </tr>
                <tr>
                    <td>Kondisional</td>
                    <td>PORSENI</td>
                    <td>Seluruh Santri</td>
                </tr>
            </tbody>
        </table>

        <style>
            /* General Table Styling */
            table {
                width: 100%;
                border-collapse: collapse;
                margin: 20px 0;
                font-family: 'Arial', sans-serif;
            }

            th,
            td {
                padding: 10px;
                text-align: left;
                border-bottom: 1px solid #ddd;
            }

            th {
                background-color: #4CAF50;
                color: white;
            }

            td {
                background-color: #f9f9f9;
            }

            /* Hover effect */
            tr:hover {
                background-color: #f1f1f1;
            }

            /* Row colors for clarity */
            tbody tr:nth-child(odd) {
                background-color: #f9f9f9;
            }

            tbody tr:nth-child(even) {
                background-color: #f1f1f1;
            }

            /* Header Styling */
            thead {
                background-color: #2C6E49;
                color: white;
            }

            thead th {
                font-size: 18px;
            }

            /* Responsiveness for small screens */
            @media (max-width: 600px) {
                table {
                    font-size: 14px;
                }

                th,
                td {
                    padding: 8px;
                }
            }
        </style>
    </div>
</x-GlobalLayout>
