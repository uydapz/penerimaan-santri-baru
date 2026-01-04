<x-DashGlobeLayout :title="$title ?? ''">
    <div class="row">
        <div class="col-md-12">
           <x-MarkPages :title="$title"/>
            <div class="card mb-4">
                <h5 class="card-header bg-primary text-white">Profil Anda</h5>
                <!-- Account -->
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-center gap-4 m-3">
                      <img src="{{ asset('admassets/img/avatars/1.jpg') }}" alt="user-avatar"
                          class="d-block rounded" height="100" width="100" id="uploadedAvatar" />
                  </div>
              </div>              
                <hr class="my-0" />
                <div class="card-body">
                  <form id="formAccountSettings" method="POST" onsubmit="return false">
                      <div class="row">
                          <div class="mb-3 col-md-12">
                              <label for="firstName" class="form-label">Nama</label>
                              <input class="form-control" type="text" id="firstName" name="firstName"
                                  value="{{ auth()->user()->fams->nama_lengkap }}" readonly />
                          </div>
                          <div class="mb-3 col-md-6">
                              <label for="email" class="form-label">Email</label>
                              <input class="form-control" type="text" id="email" name="email"
                                  value="{{ auth()->user()->email }}" readonly />
                          </div>
                          <div class="mb-3 col-md-6">
                              <label for="organization" class="form-label">Kediaman</label>
                              <input type="text" class="form-control" id="organization" name="organization"
                                  value="{{ auth()->user()->fams->tempat_tinggal }}" readonly />
                          </div>
                          <div class="mb-3 col-md-12">
                            <label for="address" class="form-label">Alamat</label>
                            <input type="text" class="form-control" id="address" name="address"
                            value="{{ auth()->user()->fams->jalan_dusun }}, {{ auth()->user()->fams->desa_kelurahan }}, {{ auth()->user()->fams->kecamatan }}, {{ auth()->user()->fams->kabupaten_kota }}, {{ auth()->user()->fams->provinsi }}, {{ auth()->user()->fams->kode_pos }}" readonly />
                          </div>
                          <div class="mb-3 col-md-6">
                              <label for="zipCode" class="form-label">Kode Pos</label>
                              <input type="text" class="form-control" id="zipCode" name="zipCode"
                              value="{{ auth()->user()->fams->kode_pos }}" readonly />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label" for="phoneNumber">No Telepon</label>
                                <div class="input-group input-group-merge">
                                    <input type="text" id="phoneNumber" name="phoneNumber" class="form-control"
                                        value="{{ auth()->user()->fams->nomor_telepon }}" readonly />
                                </div>
                            </div>
                      </div>
                  </form>
              </div>
            </div>
            <div class="card">
              <h5 class="card-header">Hapus Akun</h5>
              <div class="card-body">
                  <div class="mb-3 col-12 mb-0">
                      <div class="alert alert-warning">
                          <h6 class="alert-heading fw-bold mb-1">Apakah Anda yakin ingin menghapus akun ini? </h6>
                          <p class="mb-0">Setelah Anda menghapus akun, Anda tidak dapat kembali lagi. Pastikan Anda yakin.</p>
                      </div>
                  </div>
                  <form id="formAccountDeactivation" onsubmit="return false">
                      <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                          Hapus Permanen Akun
                      </button>
                  </form>
              </div>
          </div>
          
          <!-- Modal Konfirmasi Penghapusan -->
          <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                  <div class="modal-content">
                      <div class="modal-header">
                          <h5 class="modal-title" id="deleteAccountModalLabel">Konfirmasi Penghapusan</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                          <p>Apakah Anda yakin ingin menghapus akun ini? <br>
                              <span class="text-warning"><i class="fa fa-triangle-exclamation"></i> Semua data akan terhapus permanen!</span>
                          </p>
                      </div>
                      <div class="modal-footer">
                          <form action="/delete-account/{{ auth()->user()->id }}" method="POST">
                              @csrf
                              @method('DELETE')
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                              <button type="submit" class="btn btn-danger">Hapus Akun</button>
                          </form>
                      </div>
                  </div>
              </div>
          </div>
          
        </div>
    </div>
</x-DashGlobeLayout>
