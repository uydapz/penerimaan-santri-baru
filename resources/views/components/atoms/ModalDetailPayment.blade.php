@foreach ($reg as $r)
    <div class="modal fade" id="modalDetail{{ $r->id }}" tabindex="-1" aria-labelledby="modalDetailLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDetailLabel">Detail Santri -
                        {{ $r->regist_number ?? 'Tidak tersedia' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body" style="max-height: 80vh; overflow-y: auto;">
                    <div class="row m-2">
                        <div class="col-md-6">
                            <h5><i class="fa fa-user"></i> Data Santri</h5>
                            <p><strong>Nama:</strong> {{ $r->nama_lengkap ?? 'Tidak tersedia' }}</p>
                            <p><strong>Jenis Kelamin:</strong> {{ $r->jenis_kelamin ?? '-' }}</p>
                            <p><strong>NISN:</strong> {{ $r->nisn ?? '-' }}</p>
                            <p><strong>Tempat & Tanggal Lahir:</strong>
                                {{ $r->tempat_lahir }},
                                {{ \Carbon\Carbon::parse($r->tanggal_lahir)->format('d-m-Y') }}
                            </p>
                            <p><strong>Nomor telepon:</strong><a
                                    href="https://wa.me/{{ preg_replace('/^0/', '62', $r->nomor_telepon) }}">
                                    {{ preg_replace('/^0/', '62', $r->nomor_telepon) }}
                                </a></p>
                        </div>

                    <div class="col-md-6">
                        <h5><i class="fa fa-home"></i> Data Tempat Tinggal</h5>
                        <p><strong>Alamat:</strong>
                            {{ $r->jalan_dusun }},
                            {{ $r->desa_kelurahan }},
                            {{ $r->kecamatan }},
                            {{ $r->kabupaten_kota }},
                            {{ $r->provinsi }},
                            {{ $r->kode_pos }}
                        </p>
                        <p><strong>Tempat Tinggal:</strong>
                            {{ $r->tempat_tinggal == 'Lainnya' ? $r->deskripsi_tempat_tinggal : $r->tempat_tinggal ?? '-' }}
                        </p>
                    </div>
                </div>
                <div class="row m-2">
                    @if ($r->penyakit)
                        <div class="col-md-6">
                            <h5><i class="fa fa-heartbeat"></i> Keterangan Kesehatan</h5>
                            <p><strong>Penyakit Yang Pernah Diderita:</strong> {{ $r->penyakit }}</p>
                            @if ($r->penanganan_khusus == 1)
                                <p><strong>Penanganan Khusus:</strong> {{ $r->deskripsi_penanganan }}</p>
                            @endif
                        </div>
                    @endif

                    <div class="col-md-6">
                        <h5><i class="fa fa-graduation-cap"></i> Keterangan Pendidikan</h5>
                        <p><strong>Jenjang yang akan ditempuh:</strong> {{ $r->jenjang_pendidikan }}</p>
                        <p><strong>Riwayat pendidikan formal:</strong> {{ $r->riwayat_pendidikan_formal }}
                        </p>
                        @if ($r->riwayat_pesantren)
                            <p><strong>Riwayat pendidikan pesantren:</strong> {{ $r->riwayat_pesantren }}</p>
                        @endif
                    </div>
                </div>

                <div class="row m-2">
                    <div class="col-md-6">
                        <h5><i class="fa fa-tshirt"></i> Keterangan Seragam</h5>
                        <p><strong>Ukuran Baju:</strong> {{ $r->ukuran_baju }}</p>
                        <p><strong>Ukuran Songkok Nasional:</strong> {{ $r->ukuran_songkok }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5><i class="fa fa-users"></i> Data Wali Santri</h5>
                        <p><strong>Nama Ayah:</strong> {{ $r->nama_ayah ?? '-' }}</p>
                        <p><strong>Nik Ayah:</strong> {{ $r->nik_ayah ?? '-' }}</p>
                        <p><strong>Pekerjaan Ayah:</strong> {{ $r->pekerjaan_ayah ?? '-' }}</p>
                        <p><strong>Penghasilan Ayah:</strong> {{ $r->penghasilan_ayah ?? '-' }}</p>
                    </div>
                </div>

                <div class="row m-2">
                    <div class="col-md-4">
                        <h5><i class="fa fa-file-alt"></i> Berkas-Berkas</h5>
                        <p><strong>KTP:</strong> <img src="{{ secure_asset(asset('storage/' . $r->fileKTP)) }}"
                                alt="KTP" width="70%"></p>
                        <p><strong>KK:</strong> <img src="{{ secure_asset(asset('storage/' . $r->fileKK)) }}"
                                alt="KK" width="70%"></p>
                    </div>
                    <div class="col-md-4">
                        <p><strong>AKTA:</strong> <img src="{{ secure_asset(asset('storage/' . $r->fileAkta)) }}"
                                alt="Akta" width="70%"></p>
                        <p><strong>SK:</strong> <img src="{{ secure_asset(asset('storage/' . $r->fileSK)) }}"
                                alt="SK" width="70%"></p>
                    </div>
                    <div class="col-md-4">
                        <p><strong>IJAZAH:</strong> <img src="{{ secure_asset(asset('storage/' . $r->fileIjazah)) }}"
                                alt="Akta" width="70%"></p>
                    </div>
                </div>

                <div class="row m-2">
                    <div class="col-md-6">
                        <h5><i class="fa fa-phone"></i> Keterangan Kontak</h5>
                        <p><strong>Email akun PSB:</strong> {{ $r->user->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Username akun PSB:</strong> {{ $r->user->name }}</p>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
    </div>
@endforeach
