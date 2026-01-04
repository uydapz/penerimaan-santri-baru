<x-GlobalLayout :title="$title ?? ''">
    <div class="container p-3">
        <style>
            label {
                font-size: 16px;
            }
        </style>
        <h3 class="mb-4">Form Pendaftaran</h3>
        <x-Alert />
        <x-CheckVal />
        <form id="registrationForm" action="/send-registration" method="POST" enctype="multipart/form-data">
            @csrf
            <!-- Step 1: Keterangan Santri -->
            <div id="step1">
                <div class="row m-2 p-3">
                    <h4>Keterangan Santri</h4>
                    <div class="col-md-9 p-1">
                        <div class="form-group">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama_lengkap"
                                placeholder="Nama Lengkap Sesuai KK" name="nama_lengkap"
                                value="{{ old('nama_lengkap') }}">
                        </div>
                    </div>
                    <div class="col-md-3 p-1">
                        <label class="form-label">Jenis Kelamin</label>
                        <div class="form-group">
                            <div class="form-check form-check-inline">
                                <input type="radio" class="form-check-input" id="jenis_kelamin_laki"
                                    name="jenis_kelamin" value="Laki-Laki"
                                    {{ old('jenis_kelamin') == 'Laki-Laki' ? 'checked' : '' }}>
                                <label for="jenis_kelamin_laki" class="form-check-label">Laki-Laki</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input type="radio" class="form-check-input" id="jenis_kelamin_perempuan"
                                    name="jenis_kelamin" value="Perempuan"
                                    {{ old('jenis_kelamin') == 'Perempuan' ? 'checked' : '' }}>
                                <label for="jenis_kelamin_perempuan" class="form-check-label">Perempuan</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 p-1">
                        <div class="form-group">
                            <label for="nik" class="form-label">NIK</label>
                            <input type="number" class="form-control" id="nik" name="nik"
                                placeholder="Tulis NIK sesuai KK" value="{{ old('nik') }}">
                        </div>
                    </div>
                    <div class="col-md-6 p-1">
                        <div class="form-group">
                            <label for="nisn" class="form-label">NISN</label>
                            <input type="number" class="form-control" id="nisn" name="nisn"
                                placeholder="Kosongi Bila Tidak Memiliki NISN" value="{{ old('nisn') }}">
                        </div>
                    </div>
                    <div class="col-md-3 p-1">
                        <div class="form-group">
                            <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                            <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir"
                                placeholder="Tulis tempat lahir sesuai KK" value="{{ old('tempat_lahir') }}">
                        </div>
                    </div>
                    <div class="col-md-9 p-1">
                        <div class="form-group">
                            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir"
                                value="{{ old('tanggal_lahir') }}">
                        </div>
                    </div>
                </div>

                <div class="row m-2 p-3">
                    <h4>Keterangan Tempat Tinggal</h4>
                    <div class="col-md-8 p-1">
                        <div class="form-group">
                            <label for="jalan_dusun" class="form-label">Jalan/Dusun</label>
                            <input type="text" class="form-control" id="jalan_dusun" name="jalan_dusun"
                                placeholder="Tulis jalan/dusun sesuai KK" value="{{ old('jalan_dusun') }}">
                        </div>
                    </div>
                    <div class="col-md-4 p-1">
                        <div class="form-group">
                            <label for="desa_kelurahan" class="form-label">Desa/Kelurahan</label>
                            <input type="text" placeholder="Desa/Kelurahan" class="form-control" id="desa_kelurahan"
                                name="desa_kelurahan" value="{{ old('desa_kelurahan') }}">
                        </div>
                    </div>
                    <div class="col-md-3 p-1">
                        <div class="form-group">
                            <label for="kecamatan" class="form-label">Kecamatan</label>
                            <input type="text" class="form-control" placeholder="Kecamatan" id="kecamatan"
                                name="kecamatan" value="{{ old('kecamatan') }}">
                        </div>
                    </div>
                    <div class="col-md-3 p-1">
                        <div class="form-group">
                            <label for="kabupaten_kota" class="form-label">Kabupaten/Kota</label>
                            <input type="text" class="form-control" placeholder="Kabupaten/Kota"
                                id="kabupaten_kota" name="kabupaten_kota" value="{{ old('kabupaten_kota') }}">
                        </div>
                    </div>
                    <div class="col-md-4 p-1">
                        <div class="form-group">
                            <label for="provinsi" class="form-label">Provinsi</label>
                            <input type="text" class="form-control" placeholder="Provinsi" id="provinsi"
                                name="provinsi" value="{{ old('provinsi') }}">
                        </div>
                    </div>
                    <div class="col-md-2 p-1">
                        <div class="form-group">
                            <label for="kode_pos" class="form-label">Kode Pos</label>
                            <input type="number" class="form-control" placeholder="Kode Pos" id="kode_pos"
                                name="kode_pos" value="{{ old('kode_pos') }}">
                        </div>
                    </div>
                    <div class="col-md-7 p-1">
                        <div class="form-group">
                            <label for="tempat_tinggal" class="form-label">Tempat Tinggal Saat Ini</label>
                            <select class="form-control" id="tempat_tinggal" name="tempat_tinggal"
                                onchange="toggleTempatTinggal()">
                                <option value="" disabled selected>--Tempat Tinggal Saat Ini--</option>
                                <option value="Rumah Orangtua"
                                    {{ old('tempat_tinggal') == 'Rumah Orangtua' ? 'selected' : '' }}>Rumah Orangtua
                                </option>
                                <option value="Rumah Saudara"
                                    {{ old('tempat_tinggal') == 'Rumah Saudara' ? 'selected' : '' }}>Rumah Saudara
                                </option>
                                <option value="Rumah Kontrak"
                                    {{ old('tempat_tinggal') == 'Rumah Kontrak' ? 'selected' : '' }}>Rumah Kontrak
                                </option>
                                <option value="Kost" {{ old('tempat_tinggal') == 'Kost' ? 'selected' : '' }}>Kost
                                </option>
                                <option value="Apartement"
                                    {{ old('tempat_tinggal') == 'Apartement' ? 'selected' : '' }}>
                                    Apartement</option>
                                <option value="Lainnya" {{ old('tempat_tinggal') == 'Lainnya' ? 'selected' : '' }}>
                                    Lainnya
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-5 p-1" id="inputTempatTinggal" style="display: none;">
                        <div class="form-group">
                            <label for="deskripsi_tempat_tinggal" class="form-label">Deskripsi Tempat Tinggal</label>
                            <input type="text" class="form-control" id="deskripsi_tempat_tinggal"
                                name="deskripsi_tempat_tinggal" placeholder="Jelaskan tempat tinggal lainnya"
                                value="{{ old('deskripsi_tempat_tinggal') }}">
                        </div>
                    </div>
                </div>

                <div class="row m-2 p-3">
                    <h4>Keterangan Kesehatan</h4>
                    <div class="col-md-4 p-1">
                        <div class="form-group">
                            <label for="penyakit" class="form-label">Penyakit Yang Pernah Diderita</label>
                            <input type="text" class="form-control" id="penyakit" name="penyakit"
                                placeholder="Hanya Penyakit Kronis (Berat)" value="{{ old('penyakit') }}">
                        </div>
                    </div>
                    <div class="col-md-3 p-1">
                        <div class="form-group">
                            <label for="penanganan_khusus" class="form-label">Perlukah Penanganan Khusus</label>
                            <select class="form-control" id="penanganan_khusus" name="penanganan_khusus"
                                onchange="togglePenangananKhusus()">
                                <option value="" disabled selected>--Pilih Opsi Berikut--</option>
                                <option value="0" {{ old('penanganan_khusus') == false ? 'selected' : '' }}>
                                    Tidak
                                </option>
                                <option value="1" {{ old('penanganan_khusus') == true ? 'selected' : '' }}>Iya
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-5 p-1" id="inputPenangananKhusus" style="display: none;">
                        <div class="form-group">
                            <label for="deskripsi_penanganan" class="form-label">Deskripsi Penanganan Khusus</label>
                            <input type="text" class="form-control" id="deskripsi_penanganan"
                                name="deskripsi_penanganan" placeholder="Jelaskan penanganan khusus yang dibutuhkan"
                                value="{{ old('deskripsi_penanganan') }}">
                        </div>
                    </div>
                </div>

                <div class="row m-2 p-3">
                    <h4>Keterangan Pendidikan</h4>
                    <div class="col-md-12 p-1">
                        <div class="form-group">
                            <label for="jenjang_pendidikan" class="form-label">Jenjang Pendidikan Yang Dipilih</label>
                            <i class="form-label">Santri Yang Tidak Sekolah Bisa Memilih "Non Formal"</i>
                            <select class="form-control" id="jenjang_pendidikan" name="jenjang_pendidikan">
                                <option value="" disabled selected>--Jenjang Pendidikan Yang Dipilih--</option>
                                <option value="SMP" {{ old('jenjang_pendidikan') == 'SMP' ? 'selected' : '' }}>SMP
                                </option>
                                <option value="SMA/SMK"
                                    {{ old('jenjang_pendidikan') == 'SMA/SMK' ? 'selected' : '' }}>
                                    SMA/SMK</option>
                                <option value="Non Formal"
                                    {{ old('jenjang_pendidikan') == 'Non Formal' ? 'selected' : '' }}>Non Formal
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 p-1">
                        <div class="form-group">
                            <label for="riwayat_pendidikan_formal" class="form-label">Riwayat Pendidikan
                                Formal</label>
                            <select class="form-control" id="riwayat_pendidikan_formal"
                                name="riwayat_pendidikan_formal">
                                <option value="" disabled selected>--Riwayat Pendidikan Santri--</option>
                                <option value="SD/MI"
                                    {{ old('riwayat_pendidikan_formal') == 'SD/MI' ? 'selected' : '' }}>SD/MI</option>
                                <option value="SMP/MTS"
                                    {{ old('riwayat_pendidikan_formal') == 'SMP/MTS' ? 'selected' : '' }}>SMP/MTS
                                </option>
                                <option value="SMA/SMK"
                                    {{ old('riwayat_pendidikan_formal') == 'SMA/SMK' ? 'selected' : '' }}>SMA/SMK
                                </option>
                                <option value="Perguruan Tinggi"
                                    {{ old('riwayat_pendidikan_formal') == 'Perguruan Tinggi' ? 'selected' : '' }}>
                                    Perguruan Tinggi</option>
                                <option value="Lainnya"
                                    {{ old('riwayat_pendidikan_formal') == 'Lainnya' ? 'selected' : '' }}>Lainnya
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 p-1">
                        <div class="form-group">
                            <label for="riwayat_pesantren" class="form-label">Riwayat Pendidikan Pesantren</label>
                            <input type="text" class="form-control" id="riwayat_pesantren"
                                name="riwayat_pesantren" value="{{ old('riwayat_pesantren') }}"
                                placeholder="lewati jika tidak ada">
                        </div>
                    </div>
                </div>

                <div class="row m-2 p-3">
                    <h4>Keterangan Seragam</h4>
                    <div class="col-md-6 p-1">
                        <div class="form-group">
                            <label for="ukuranBaju" class="form-label">UKURAN BAJU *</label>
                            <select class="form-control" id="ukuranBaju" name="ukuran_baju">
                                <option value="" disabled selected>--Pilih Ukuran Baju--</option>
                                <option value="S" {{ old('ukuran_baju') == 'S' ? 'selected' : '' }}>UKURAN S (L.
                                    DADA
                                    110 X P. BAJU 70 X P. LENGAN 58)</option>
                                <option value="M" {{ old('ukuran_baju') == 'M' ? 'selected' : '' }}>UKURAN M (L.
                                    DADA
                                    114 X P. BAJU 73 X P. LENGAN 58)</option>
                                <option value="L" {{ old('ukuran_baju') == 'L' ? 'selected' : '' }}>UKURAN L (L.
                                    DADA
                                    116 X P. BAJU 73 X P. LENGAN 58)</option>
                                <option value="XL" {{ old('ukuran_baju') == 'XL' ? 'selected' : '' }}>UKURAN XL
                                    (L.
                                    DADA 122 X P. BAJU 75 X P. LENGAN 60)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 p-1">
                        <div class="form-group">
                            <label for="ukuranSongkok" class="form-label">UKURAN SONGKOK (NASIONAL) *</label>
                            <select class="form-control" id="ukuranSongkok" name="ukuran_songkok">
                                <option value="" disabled selected>--Pilih Ukuran Songkok--</option>
                                @for ($i = 4; $i <= 10; $i++)
                                    <option value="{{ $i }}"
                                        {{ old('ukuran_songkok') == $i ? 'selected' : '' }}>NO. {{ $i }}
                                        (TINGGI 9)</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row m-2 p-3">
                    <h4>Keterangan Orangtua/Wali</h4>
                    <div class="col-md-8 p-1">
                        <div class="form-group">
                            <label for="nama_ayah" class="form-label">Nama Ayah</label>
                            <input type="text" class="form-control" id="nama_ayah" name="nama_ayah"
                                placeholder="Nama Lengkap Ayah" value="{{ old('nama_ayah') }}" />
                        </div>
                    </div>
                    <div class="col-md-4 p-1">
                        <div class="form-group">
                            <label for="nik_ayah" class="form-label">NIK Ayah</label>
                            <input type="number" class="form-control" id="nik_ayah" name="nik_ayah"
                                placeholder="NIK Ayah" value="{{ old('nik_ayah') }}" />
                        </div>
                    </div>
                    <div class="col-md-4 p-1">
                        <div class="form-group">
                            <label for="pekerjaan_ayah" class="form-label">Pekerjaan Ayah</label>
                            <input type="text" class="form-control" id="pekerjaan_ayah" name="pekerjaan_ayah"
                                placeholder="Pekerjaan Ayah" value="{{ old('pekerjaan_ayah') }}" />
                        </div>
                    </div>
                    <div class="col-md-8 p-1">
                        <div class="form-group">
                            <label for="penghasilan_ayah" class="form-label">Penghasilan Perbulan</label>
                            <select class="form-select" id="penghasilan_ayah" name="penghasilan_ayah">
                                <option value="" disabled selected>--Pilih Penghasilan--</option>
                                <option value="Tidak Punya Penghasilan"
                                    {{ old('penghasilan_ayah') == 'Tidak Punya Penghasilan' ? 'selected' : '' }}>Tidak
                                    Punya Penghasilan</option>
                                <option value="Kurang Dari Rp.500.000"
                                    {{ old('penghasilan_ayah') == 'Kurang Dari Rp.500.000' ? 'selected' : '' }}>Kurang
                                    Dari
                                    Rp.500.000</option>
                                <option value="Rp.500.000 - Rp.1.000.000"
                                    {{ old('penghasilan_ayah') == 'Rp.500.000 - Rp.1.000.000' ? 'selected' : '' }}>
                                    Rp.500.000 - Rp.1.000.000</option>
                                <option value="Rp.1.000.000 - Rp.2.000.000"
                                    {{ old('penghasilan_ayah') == 'Rp.1.000.000 - Rp.2.000.000' ? 'selected' : '' }}>
                                    Rp.1.000.000 - Rp.2.000.000</option>
                                <option value="Rp.2.000.000 - Rp.3.000.000"
                                    {{ old('penghasilan_ayah') == 'Rp.2.000.000 - Rp.3.000.000' ? 'selected' : '' }}>
                                    Rp.2.000.000 - Rp.3.000.000</option>
                                <option value="Lebih Dari Rp.3.000.000"
                                    {{ old('penghasilan_ayah') == 'Lebih Dari Rp.3.000.000' ? 'selected' : '' }}>Lebih
                                    Dari
                                    Rp.3.000.000</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-8 p-1">
                        <div class="form-group">
                            <label for="nama_ibu" class="form-label">Nama Ibu</label>
                            <input type="text" class="form-control" id="nama_ibu" name="nama_ibu"
                                placeholder="Nama Lengkap Ibu" value="{{ old('nama_ibu') }}" />
                        </div>
                    </div>
                    <div class="col-md-4 p-1">
                        <div class="form-group">
                            <label for="nik_ibu" class="form-label">NIK Ibu</label>
                            <input type="number" class="form-control" id="nik_ibu" name="nik_ibu"
                                placeholder="NIK Ibu" value="{{ old('nik_ibu') }}" />
                        </div>
                    </div>
                    <div class="col-md-4 p-1">
                        <div class="form-group">
                            <label for="pekerjaan_ibu" class="form-label">Pekerjaan Ibu</label>
                            <input type="text" class="form-control" id="pekerjaan_ibu" name="pekerjaan_ibu"
                                placeholder="Pekerjaan Ibu" value="{{ old('pekerjaan_ibu') }}" />
                        </div>
                    </div>
                    <div class="col-md-8 p-1">
                        <div class="form-group">
                            <label for="penghasilan_ibu" class="form-label">Penghasilan Perbulan</label>
                            <select class="form-select" id="penghasilan_ibu" name="penghasilan_ibu">
                                <option value="" disabled selected>--Pilih Penghasilan--</option>
                                <option value="Tidak Punya Penghasilan"
                                    {{ old('penghasilan_ibu') == 'Tidak Punya Penghasilan' ? 'selected' : '' }}>Tidak
                                    Punya
                                    Penghasilan</option>
                                <option value="Kurang Dari Rp.500.000"
                                    {{ old('penghasilan_ibu') == 'Kurang Dari Rp.500.000' ? 'selected' : '' }}>Kurang
                                    Dari
                                    Rp.500.000</option>
                                <option value="Rp.500.000 - Rp.1.000.000"
                                    {{ old('penghasilan_ibu') == 'Rp.500.000 - Rp.1.000.000' ? 'selected' : '' }}>
                                    Rp.500.000 - Rp.1.000.000</option>
                                <option value="Rp.1.000.000 - Rp.2.000.000"
                                    {{ old('penghasilan_ibu') == 'Rp.1.000.000 - Rp.2.000.000' ? 'selected' : '' }}>
                                    Rp.1.000.000 - Rp.2.000.000</option>
                                <option value="Rp.2.000.000 - Rp.3.000.000"
                                    {{ old('penghasilan_ibu') == 'Rp.2.000.000 - Rp.3.000.000' ? 'selected' : '' }}>
                                    Rp.2.000.000 - Rp.3.000.000</option>
                                <option value="Lebih Dari Rp.3.000.000"
                                    {{ old('penghasilan_ibu') == 'Lebih Dari Rp.3.000.000' ? 'selected' : '' }}>Lebih
                                    Dari
                                    Rp.3.000.000</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12 p-1">
                        <div class="form-group">
                            <label for="nomor_telepon" class="form-label">Nomor Telepon Aktif</label>
                            <input type="number" class="form-control" id="nomor_telepon" name="nomor_telepon"
                                placeholder="Usahakan berawalan 08/62" value="{{ old('nomor_telepon') }}" />
                        </div>
                    </div>
                </div>
                <div class="row m-2 p-3">
                    <h4>Buat Pengguna Situs Baru</h4>
                    <div class="col-md-4 p-1">
                        <div class="form-group">
                            <label for="email" class="form-label">Email (Opsional)</label>
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="Email" value="{{ old('email') }}" />
                        </div>
                    </div>
                    <div class="col-md-4 p-1">
                        <div class="form-group">
                            <label for="name" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="name" name="name"
                                placeholder="Bebas, Tidak Wajib Formal (Username)" value="{{ old('name') }}" />
                        </div>
                    </div>
                    <div class="col-md-4 p-1">
                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password"
                                    placeholder="Password" value="{{ old('password') }}" />
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                        🤨
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                        document.getElementById('togglePassword').addEventListener('click', function() {
                            const passwordField = document.getElementById('password');
                            const type = passwordField.type === 'password' ? 'text' : 'password';
                            passwordField.type = type;
                            this.textContent = type === 'password' ? '🤨' : '😑';
                        });
                    </script>
                </div>
            </div>


            <!-- Step 2: Berkas Persyaratan -->
            <div id="step2" style="display: none;">
                <style>
                    .file-upload-area {
                        border: 2px dashed #007bff;
                        padding: 40px;
                        text-align: center;
                        background-color: #f8f9fa;
                        cursor: pointer;
                        transition: background-color 0.3s;
                    }

                    .file-upload-area:hover {
                        background-color: #e9ecef;
                    }

                    .file-upload-area input[type="file"] {
                        display: none;
                    }

                    .file-upload-area .file-name {
                        margin-top: 10px;
                        font-size: 18px;
                        color: #007bff;
                    }

                    .file-upload-area .preview-img {
                        max-width: 250px;
                        display: none;
                        margin: 10px auto;
                        /* Pusatkan gambar */
                        border-radius: 5px;
                        box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.2);
                    }
                </style>

                <div class="row m-2 p-3">
                    <h4>Berkas Persyaratan</h4>

                    <!-- Upload KTP -->
                    <div class="col-md-12 p-1">
                        <div class="form-group">
                            <label for="fileKTP" class="form-label">Upload Dokumen KTP</label>
                            <div class="file-upload-area">
                                <input type="file" id="fileKTP" name="fileKTP" accept="image/*">
                                <p style="font-size: 1.5rem; color: #000000;">Upload Dokumen KTP</p>
                                <p style="color: #000000;">Klik atau Drag & Drop</p>
                                <p class="text-muted">Format: JPG, JPEG ,PNG (Max: 2MB)</p>
                                <div id="fileKTPName" class="file-name"></div>
                                <img id="fileKTPPreview" class="preview-img img-fluid"
                                    style="max-width: 100%; height: auto; border-radius: 5px; display: none;">
                            </div>
                        </div>
                    </div>

                    <!-- Upload KK -->
                    <div class="col-md-12 p-1">
                        <div class="form-group">
                            <label for="fileKK" class="form-label">Upload Dokumen Kartu Keluarga</label>
                            <div class="file-upload-area">
                                <input type="file" id="fileKK" name="fileKK" accept="image/*">
                                <p style="font-size: 1.5rem; color: #000000;">Upload Dokumen KK</p>
                                <p style="color: #000000;">Klik atau Drag & Drop</p>
                                <p style="font-size: 1.5rem; color: #000000;">Klik atau Drag & Drop</p>
                                <p class="text-muted">Format: JPG, JPEG ,PNG (Max: 2MB)</p>
                                <div id="fileKKName" class="file-name"></div>
                                <img id="fileKKPreview" class="preview-img img-fluid"
                                    style="max-width: 100%; height: auto; border-radius: 5px; display: none;">
                            </div>
                        </div>
                    </div>

                    <!-- Upload Akta -->
                    <div class="col-md-12 p-1">
                        <div class="form-group">
                            <label for="fileAkta" class="form-label">Upload Dokumen Akta Kelahiran</label>
                            <div class="file-upload-area">
                                <input type="file" id="fileAkta" name="fileAkta" accept="image/*">
                                <p style="font-size: 1.5rem; color: #000000;">Upload Dokumen Akta</p>
                                <p style="color: #000000;">Klik atau Drag & Drop</p>
                                <p class="text-muted">Format: JPG, JPEG ,PNG (Max: 2MB)</p>
                                <div id="fileAktaName" class="file-name"></div>
                                <img id="fileAktaPreview" class="preview-img img-fluid"
                                    style="max-width: 100%; height: auto; border-radius: 5px; display: none;">
                            </div>
                        </div>
                    </div>

                    <!-- Upload File Ijazah Opsional -->
                    <div class="col-md-12 p-1">
                        <div class="form-group">
                            <label for="fileIjazah" class="form-label">Upload Dokumen Ijazah (Opsional)</label>
                            <div class="file-upload-area text-center">
                                <input type="file" id="fileIjazah" name="fileIjazah" accept="image/*">
                                <p style="font-size: 1.5rem; color: #000000;">Upload Dokumen Ijazah</p>
                                <p style="color: #000000;">Klik atau Drag & Drop</p>
                                <p class="text-muted">Format: JPG, JPEG, PNG (Max: 2MB)</p>
                                <div id="fileIjazahName" class="file-name"></div>
                                <img id="fileIjazahPreview" class="preview-img img-fluid"
                                    style="max-width: 100%; height: auto; border-radius: 5px; display: none;">
                            </div>
                        </div>
                    </div>


                    <!-- Upload Surat Kesehatan -->
                    <div class="col-md-12 p-1">
                        <div class="form-group">
                            <label for="fileSK" class="form-label">Upload Dokumen Surat Kesehatan (Opsional)</label>
                            <div class="file-upload-area">
                                <input type="file" id="fileSK" name="fileSK" accept="image/*">
                                <p style="font-size: 1.5rem; color: #000000;">Upload Dokumen SK</p>
                                <p style="color: #000000;">Klik atau Drag & Drop</p>
                                <p class="text-muted">Format: JPG, JPEG ,PNG (Max: 2MB)</p>
                                <div id="fileSKName" class="file-name"></div>
                                <img id="fileSKPreview" class="preview-img img-fluid"
                                    style="max-width: 100%; height: auto; border-radius: 5px; display: none;">
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Navigation Buttons -->
            <div class="d-flex justify-content-between">
                <button type="button" class="btn btn-secondary" id="previousBtn" style="display: none;"
                    onclick="changeStep(-1)">
                    Halaman Sebelumnya ⬅️
                </button>
                <button type="button" class="btn btn-success" id="nextBtn" onclick="changeStep(1)">
                    Halaman Selanjutnya ➡️
                </button>
                <button type="submit" class="btn btn-primary ms-auto" id="submitBtn" style="display: none;">
                    Submit ✅
                </button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set default value when the page loads (if any value is already selected)
        document.addEventListener('DOMContentLoaded', function() {
            var pendidikan = document.getElementById('jenjang_pendidikan').value;
            var nominalPembayaran = document.getElementById('nominal_pembayaran');

            if (pendidikan === 'Non Formal') {
                nominalPembayaran.value = 'Rp. 4.995.000';
            } else {
                nominalPembayaran.value = 'Rp. 5.030.000';
            }
        });

        document.addEventListener("DOMContentLoaded", function() {
            toggleTempatTinggal();
            togglePenangananKhusus();

            ['fileKTP', 'fileKK', 'fileAkta', 'fileIjazah', 'fileSK'].forEach(id => {
                const input = document.getElementById(id);
                if (input) {
                    input.addEventListener('change', function() {
                        displayFileInfo(input.id);
                    });
                }
            });

            document.querySelectorAll('.file-upload-area').forEach(area => {
                area.addEventListener('dragover', event => {
                    event.preventDefault();
                    area.classList.add('dragover');
                });

                area.addEventListener('dragleave', () => area.classList.remove('dragover'));

                area.addEventListener('drop', event => {
                    event.preventDefault();
                    area.classList.remove('dragover');
                    const input = area.querySelector('input[type="file"]');
                    if (input && event.dataTransfer.files.length > 0) {
                        input.files = event.dataTransfer.files;
                        displayFileInfo(input.id);
                    }
                });

                area.addEventListener('click', () => {
                    const input = area.querySelector('input[type="file"]');
                    input.click();
                    input.addEventListener('change', () => displayFileInfo(input.id));
                });
            });
        });

        function toggleElement(selectId, targetId, conditionValue) {
            const select = document.getElementById(selectId);
            const target = document.getElementById(targetId);
            if (select && target) {
                target.style.display = select.value === conditionValue ? 'block' : 'none';
            }
        }

        function toggleTempatTinggal() {
            toggleElement('tempat_tinggal', 'inputTempatTinggal', 'Lainnya');
        }

        function togglePenangananKhusus() {
            toggleElement('penanganan_khusus', 'inputPenangananKhusus', '1');
        }

        function displayFileInfo(inputId) {
            const input = document.getElementById(inputId);
            const fileName = document.getElementById(`${inputId}Name`);
            const preview = document.getElementById(`${inputId}Preview`);

            if (input.files.length > 0) {
                const file = input.files[0];
                fileName.textContent = file.name;

                if (file.type.startsWith("image/")) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = "block";
                    };
                    reader.readAsDataURL(file);
                }
            }
        }

        let currentStep = 1;
        const totalSteps = 2;

        function changeStep(step) {
            currentStep = Math.min(Math.max(currentStep + step, 1), totalSteps);

            document.getElementById('step1').style.display = currentStep === 1 ? 'block' : 'none';
            document.getElementById('step2').style.display = currentStep === 2 ? 'block' : 'none';
            document.getElementById('previousBtn').style.display = currentStep === 1 ? 'none' : 'inline-block';
            document.getElementById('nextBtn').style.display = currentStep === 1 ? 'inline-block' : 'none';
            document.getElementById('submitBtn').style.display = currentStep === 2 ? 'inline-block' : 'none';
        }
    </script>

</x-GlobalLayout>
