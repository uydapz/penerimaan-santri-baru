<x-GlobalLayout :title="$title ?? ''">
    <x-Hero :title="$title ?? ''"/>
    <div class="container">
        <div class="container section-title" data-aos="fade-up">
            <span>PROSEDUR PENDAFTARAN SANTRI BARU<br></span>
            <h2>PROSEDUR PENDAFTARAN SANTRI BARU</h2>
        </div><!-- End Section Title -->
        <div class="row gy-4">
            <div class="col-lg-12 content" data-aos="fade-up" data-aos-delay="200">
                <style>
                    table {
                        width: 100%;
                        border-radius:8px;
                        border-collapse: collapse;
                        margin: 20px 0;
                        font-size: 16px;
                    }
                    table, th, td {
                        border: 1px solid #000;
                    }
                    th, td {
                        padding: 10px;
                        text-align: left;
                    }
                    th {
                        background-color: #f4f4f4;
                    }
                </style>
            </head>
            <body>
                <table>
                    <tr>
                        <th>Poin</th>
                        <th>Deskripsi</th>
                    </tr>
                    <tr>
                        <td>Cara Pendaftaran</td>
                        <td>
                            <b>Online:</b> Mengisi formulir pendaftaran melalui website: <a href="http://psb.santripasir.id">Klik</a>.<br>
                            <b>Offline:</b> Datang langsung ke pondok pesantren.
                        </td>
                    </tr>
                    <tr>
                        <td>Langkah Pendaftaran</td>
                        <td>
                            1. Mengisi formulir pendaftaran melalui website.<br>
                            2. Membayar biaya pendaftaran ke nomor rekening yang tertera pada formulir pendaftaran.
                        </td>
                    </tr>
                    <tr>
                        <td>Biaya Pendidikan</td>
                        <td>Biaya dapat bervariasi, dengan keringanan untuk santri berprestasi (kriteria diperlukan).</td>
                    </tr>
                    <tr>
                        <td>Ketentuan Biaya</td>
                        <td>
                            1. Biaya formulir pendaftaran: Rp 100.000.<br>
                            2. Santri baru diterima setelah pembayaran biaya daftar ulang.<br>
                            3. Biaya perlengkapan dapat dilunasi bersamaan dengan daftar ulang atau sebelum masuk pesantren 
                            <br>
                            <br>
                            <ul>
                                <li>
                                    Gelombang 1 (Januari - Februari) Mendapat potongan biaya uang gedeung sebesar Rp. 1.000.000<br>
                                </li>
                                <li>
                                    Gelombang 2 (Maret - April) Mendapat potongan biaya uang gedeung sebesar Rp. 500.000<br>
                                </li>
                                <li>
                                    Gelombang 3 (Mei - Juni) 
                                </li>
                            </ul>
                        </td>
                    </tr>
                    <tr>
                        <td>Syarat Pendaftaran</td>
                        <td>
                            <b>Jalur Masuk:</b><br>
                            - Reguler<br>
                            - Beasiswa/Prestasi (kriteria teruji).<br><br>
                            <b>Dokumen Persyaratan:</b><br>
                            - Mengisi formulir<br>
                            - Membayar administrasi Rp 100.000<br>
                            - Cetak formulir pendaftaran<br>
                            - Surat pernyataan<br>
                            - Fotokopi Kartu Keluarga, Akte Kelahiran, KTP orang tua, Ijazah terakhir<br>
                            - Surat keterangan kesehatan.<br><br>
                            <b>Khusus Santri Mutasi:</b><br>
                            - Surat mutasi dan SKKB dari lembaga asal.
                        </td>
                    </tr>
                    <tr>
                        <td>Ketentuan Daftar Ulang</td>
                        <td>
                            1. Menyerahkan cetak formulir pendaftaran.<br>
                            2. Melengkapi kekurangan berkas persyaratan.<br>
                            3. Orang Tua/Wali melunasi administrasi.<br>
                            4. Penentuan asrama dan kamar.
                        </td>
                    </tr>
                </table>
            </div>
        </div>

    </div>
</x-GlobalLayout>
