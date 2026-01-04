<div class="row">
    <div class="col-lg-12 mb-4 order-0">
        <div class="card shadow-sm border-0">
            <div class="d-flex align-items-end row">
                <div class="col-sm-12">
                    <div class="card-body">
                        <h5 class="card-title text-primary fw-bold">
                            Selamat datang di gerbang utama pesantren,
                            <span class="text-lowercase">{{ auth()->user()->fams->nama_lengkap }}</span>! 🎉
                        </h5>
                        <p class="mb-4 text-muted">Periksa ulang dulu ya informasi berikut sebelum melanjutkan ke tahap
                            pembayaran 😊🙏</p>

                        <ul class="mb-4">
                            <li><i class="fa fa-id-badge"></i> <strong>Nomor Pendaftaranmu :</strong>
                                {{ auth()->user()->fams->regist_number ?? '-' }}</li>

                            <p><i class="fa fa-triangle-exclamation text-warning"></i> Proses formulir terlebih
                                dahulu! kemudian unduh!!.
                            </p>
                            <a href="/generate-docx" class="btn btn-warning"><i class="fa fa-gears"></i>
                                Proses Formulir</a>
                            @if (auth()->user()->fams->form_generated == 1)
                                <a href="{{ route('download.docx', ['filename' => 'Formulir_Santri_' . auth()->user()->fams->regist_number . '.docx']) }}"
                                    class="btn btn-success"><i class="fa fa-download"></i>
                                    Unduh Formulir
                            @endif
                            </a>

                        </ul>

                        <div class="wali-card p-4 mb-4">
                            <h6 class="section-title"><i class="fa fa-user"></i> Keterangan Santri</h6>
                            <ul class="wali-list text-capitalize">
                                <li><i class="fa fa-user"></i> <strong>Nama Lengkap:</strong>
                                    {{ auth()->user()->fams->nama_lengkap ?? '-' }}</li>
                                <li><i class="fa fa-transgender"></i> <strong>Jenis Kelamin:</strong>
                                    {{ auth()->user()->fams->jenis_kelamin ?? '-' }}</li>
                                <li><i class="fa fa-id-card"></i> <strong>NIK:</strong>
                                    {{ auth()->user()->fams->nik ?? '-' }}
                                </li>
                                <li><i class="fa fa-id-card-alt"></i> <strong>NISN:</strong>
                                    {{ auth()->user()->fams->nisn ?? '-' }}</li>
                                <li><i class="fa fa-calendar-day"></i> <strong>TTL:</strong>
                                    {{ auth()->user()->fams->tempat_lahir ?? '-' }},
                                    {{ \Carbon\Carbon::parse(auth()->user()->fams->tanggal_lahir ?? '-')->format('d-m-Y') }}
                                </li>
                            </ul>
                        </div>

                        <div class="wali-card p-4 mb-4">
                            <h6 class="section-title"><i class="fa fa-home"></i> Keterangan Tempat Tinggal</h6>
                            <ul class="wali-list text-capitalize">
                                <li><i class="fa fa-map-marker-alt"></i> <strong>Alamat:</strong>
                                    {{ auth()->user()->fams->jalan_dusun ?? '-' }},
                                    {{ auth()->user()->fams->desa_kelurahan ?? '-' }},
                                    {{ auth()->user()->fams->kecamatan ?? '-' }},
                                    {{ auth()->user()->fams->kabupaten_kota ?? '-' }},
                                    {{ auth()->user()->fams->provinsi ?? '-' }},
                                    {{ auth()->user()->fams->kode_pos ?? '-' }}.</li>
                                @if (auth()->user()->fams->tempat_tinggal != 'Lainnya')
                                    <li><i class="fa fa-map-pin"></i> <strong>Tempat Tinggal:</strong>
                                        {{ auth()->user()->fams->tempat_tinggal ?? '-' }}</li>
                                @elseif(auth()->user()->fams->tempat_tinggal == 'Lainnya')
                                    <li><i class="fa fa-map-signs"></i> <strong>Tempat Tinggal:</strong>
                                        {{ auth()->user()->fams->deskripsi_tempat_tinggal ?? '-' }}</li>
                                @endif
                            </ul>
                        </div>

                        @if (auth()->user()->fams->penyakit != null)
                            <div class="wali-card p-4 mb-4">
                                <h6 class="section-title"><i class="fa fa-heartbeat"></i> Keterangan Kesehatan</h6>
                                <ul class="wali-list text-capitalize">
                                    <li><i class="fa fa-prescription-bottle"></i> <strong>Penyakit Yang Pernah
                                            Diderita:</strong> {{ auth()->user()->fams->penyakit ?? '-' }}</li>
                                    @if (auth()->user()->fams->penanganan_khusus == 1)
                                        <li><i class="fa fa-notes-medical"></i> <strong>Penanganan Khusus:</strong>
                                            {{ auth()->user()->fams->deskripsi_penanganan ?? '-' }}</li>
                                    @endif
                                </ul>
                            </div>
                        @endif

                        <div class="wali-card p-4 mb-4">
                            <h6 class="section-title"><i class="fa fa-graduation-cap"></i> Keterangan Pendidikan</h6>
                            <ul class="wali-list text-capitalize">
                                <li><i class="fa fa-school"></i> <strong>Jenjang yang akan ditempuh:</strong>
                                    {{ auth()->user()->fams->jenjang_pendidikan ?? '-' }}</li>
                                <li><i class="fa fa-book"></i> <strong>Riwayat pendidikan formal:</strong>
                                    {{ auth()->user()->fams->riwayat_pendidikan_formal ?? '-' }}</li>
                                @if (auth()->user()->fams->riwayat_pesantren != null)
                                    <li><i class="fa fa-cogs"></i> <strong>Riwayat pendidikan pesantren:</strong>
                                        {{ auth()->user()->fams->riwayat_pesantren ?? '-' }}</li>
                                @endif
                            </ul>
                        </div>

                        <div class="wali-card p-4 mb-4">
                            <h6 class="section-title"><i class="fa fa-tshirt"></i> Keterangan Seragam</h6>
                            <ul class="wali-list text-capitalize">
                                <li><i class="fa fa-tshirt"></i> <strong>Ukuran Baju:</strong>
                                    {{ auth()->user()->fams->ukuran_baju ?? '-' }}</li>
                                <li><i class="fa fa-cogs"></i> <strong>Ukuran Songkok Nasional:</strong>
                                    {{ auth()->user()->fams->ukuran_songkok ?? '-' }}</li>
                            </ul>
                        </div>

                        <div class="wali-card p-4 mb-4">
                            <h6 class="section-title"><i class="fa fa-users"></i> Keterangan Wali Santri</h6>
                            <div class="row">
                                <div class="col-sm-6">
                                    <ul class="wali-list text-capitalize">
                                        <li><i class="fa fa-user"></i> <strong>Nama Ayah:</strong>
                                            {{ auth()->user()->fams->nama_ayah ?? '-' }}</li>
                                        <li><i class="fa fa-id-card"></i> <strong>NIK:</strong>
                                            {{ auth()->user()->fams->nik_ayah ?? '-' }}</li>
                                        <li><i class="fa fa-briefcase"></i> <strong>Pekerjaan:</strong>
                                            {{ auth()->user()->fams->pekerjaan_ayah ?? '-' }}</li>
                                        <li><i class="fa fa-wallet"></i> <strong>Penghasilan:</strong>
                                            {{ auth()->user()->fams->penghasilan_ayah ?? '-' }}</li>
                                    </ul>
                                </div>
                                <div class="col-sm-6">
                                    <ul class="wali-list text-capitalize">
                                        <li><i class="fa fa-user"></i> <strong>Nama Ibu:</strong>
                                            {{ auth()->user()->fams->nama_ibu ?? '-' }}</li>
                                        <li><i class="fa fa-id-card"></i> <strong>NIK:</strong>
                                            {{ auth()->user()->fams->nik_ibu ?? '-' }}</li>
                                        <li><i class="fa fa-briefcase"></i> <strong>Pekerjaan:</strong>
                                            {{ auth()->user()->fams->pekerjaan_ibu ?? '-' }}</li>
                                        <li><i class="fa fa-wallet"></i> <strong>Penghasilan:</strong>
                                            {{ auth()->user()->fams->penghasilan_ibu ?? '-' }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="wali-card p-4 mb-4">
                            <h6 class="section-title"><i class="fa fa-phone"></i> Keterangan Kontak</h6>
                            <ul class="wali-list text-capitalize">
                                <li><i class="fa fa-phone"></i> <strong>Nomor telepon:</strong>
                                    {{ auth()->user()->fams->nomor_telepon ?? '-' }}</li>
                                <li><i class="fa fa-envelope"></i> <strong>Email akun PSB:</strong>
                                    {{ auth()->user()->email ?? '-' }}</li>
                                <li><i class="fa fa-user"></i> <strong>Username akun PSB:</strong>
                                    {{ auth()->user()->name ?? '-' }}</li>
                                <li><i class="fa fa-key"></i> <strong>Password:</strong> Hubungi Admin Seputar Sandi
                                    Akun</li>
                            </ul>
                        </div>

                        <div class="wali-card p-4 mb-4">
                            <h6 class="section-title"><i class="fa fa-file-alt"></i> Berkas-Berkas</h6>
                            <ul class="wali-list text-capitalize">
                                <li><i class="fa fa-id-card"></i> <strong>KTP:</strong> <img
                                        src="{{ secure_asset(asset('storage/' . auth()->user()->fams->fileKTP ?? '-')) }}"
                                        alt="KTP" width="70%"></li>
                                <br>
                                <li><i class="fa fa-id-card"></i> <strong>KK:</strong> <img
                                        src="{{ secure_asset(asset('storage/' . auth()->user()->fams->fileKK ?? '-')) }}"
                                        alt="KK" width="70%"></li>
                                <br>
                                <li><i class="fa fa-certificate"></i> <strong>AKTA:</strong> <img
                                        src="{{ secure_asset(asset('storage/' . auth()->user()->fams->fileAkta ?? '-')) }}"
                                        alt="Akta" width="70%"></li>
                                <br>
                                <li><i class="fa fa-file"></i> <strong>SK:</strong> <img
                                        src="{{ secure_asset(asset('storage/' . auth()->user()->fams->fileSK ?? '-')) }}"
                                        alt="SK" width="70%"></li>
                                <li><i class="fa fa-user"></i> <strong>IJAZAH:</strong> <img
                                        src="{{ secure_asset(asset('storage/' . auth()->user()->fams->fileIjazah ?? '-')) }}"
                                        alt="Ijazah" width="70%"></li>
                            </ul>
                        </div>

                        <h6 class="section-title"><i class="fa fa-credit-card"></i> Status Pembayaran</h6>
                        <ul class="mb-4">
                            <li><i
                                    class=" {{ auth()->user()->fams->pay->status_payment == 1 ? 'fa fa-check-circle text-success' : 'fa fa-circle-xmark text-danger' }}"></i>
                                <strong>Status Pendaftaran:</strong>
                                {{ auth()->user()->fams->pay->status_payment == 1 ? 'Diverifikasi' : 'Belum diverifikasi' }}
                            </li>
                            @if (auth()->user()->fams->jenjang_pendidikan == 'Non Formal')
                                <li><i class="fa fa-dollar-sign"></i> <strong>Total Pembayaran:</strong> Rp. 3.995.000
                                </li>
                            @else
                                <li><i class="fa fa-dollar-sign"></i> <strong>Total Pembayaran:</strong> Rp. 4.030.000
                                </li>
                            @endif
                        </ul>
                        @if (auth()->user()->fams->pay->bukti_tf == null || auth()->user()->fams->pay->status_payment != 1)
                            <p><i class="fa fa-triangle-exclamation text-warning"></i> Bila Ada Kesalahan Anda Dapat
                                Menghapus Data Dan Mengulangnya, Jika Dirasa Sudah Benar..Silahkan Lanjutkan Pembayaran.
                            </p>

                            <!-- Tombol Hapus Data -->
                            <a href="#" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                data-bs-target="#deleteConfirmationModal"><i class="fa fa-trash"></i> Hapus Data ?</a>
                            <a href="/dashboard/payment" class="btn btn-sm btn-outline-success"><i
                                    class="fa fa-credit-card"></i>
                                Lanjutkan Pembayaran</a>

                            <!-- Modal Konfirmasi Hapus -->
                            <div class="modal fade" id="deleteConfirmationModal" tabindex="-1"
                                aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="deleteConfirmationModalLabel">Konfirmasi
                                                Penghapusan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Apakah Anda yakin ingin menghapus data ini?, Lebih berhati hati saat
                                                mengisi
                                                formulir <br><span class="text-warning"><i
                                                        class="fa fa-triangle-exclamation"></i> Semua
                                                    data akan terhapus permanen!</span></p>
                                        </div>
                                        <div class="modal-footer">
                                            <form action="/del-registration/{{ auth()->user()->fams->id }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .wali-card {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .section-title {
        border-bottom: 2px solid #00648b;
        padding-bottom: 5px;
        margin-bottom: 15px;
        font-size: 1.2rem;
        color: #00648b;
        font-weight: bold;
    }

    .wali-list {
        list-style: none;
        padding: 0;
    }

    .wali-list li {
        display: flex;
        align-items: center;
        margin-bottom: 8px;
        font-size: 1rem;
    }

    .wali-list li i {
        margin-right: 8px;
        color: #00648b;
    }
</style>
