<x-DashGlobeLayout :title="'Notifikasi'">
    <x-Alert />
    <x-CheckVal />
    <div class="row">
        <div class="col-md-12">
            @if (auth()->user()->role == 0)
                <x-MarkPages :title="$title" />
            @endif
            <div class="card shadow-lg mb-4">
                <h5 class="card-header bg-primary text-white">Notifikasi</h5>
                <!-- Account -->
                <div class="card-body">
                    <div class="d-flex justify-content-end mb-3 mt-2">
                        <form action="{{ route('notifikasi.destroyAll') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-warning btn-sm">Hapus Semua Notifikasi</button>
                        </form>
                    </div>

                    @if ($notifications->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Pengirim</th>
                                        <th>Judul</th>
                                        <th>Isi Pesan</th>
                                        <th>Waktu</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($notifications as $n)
                                        <tr>
                                            <td>{{ $n->data['pengirim'] }}</td>
                                            <td><strong>{{ $n->data['title'] }}</strong></td>
                                            <td>{{ $n->data['body'] }}</td>
                                            <td>{{ $n->created_at->diffForHumans() }}</td>
                                            <td>
                                                <form action="{{ route('notifikasi.destroy', $n->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Pengirim</th>
                                        <th>Judul</th>
                                        <th>Isi Pesan</th>
                                        <th>Waktu</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            <h6>Pesan Kosong</h6>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    @endif

                    @if (auth()->user()->role == 1)
                        <div class="container mt-5">
                            <h4 class="text-primary">Kirim Pesan</h4>
                            <form action="{{ route('send.notifikasi') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="senderName">Pengirim:</label>
                                    <input type="text" id="senderName" name="senderName" class="form-control"
                                        required>

                                    <label for="title" class="mt-3">Judul:</label>
                                    <input type="text" id="title" name="title" class="form-control" required>

                                    <label for="body" class="mt-3">Pesan:</label>
                                    <input type="text" id="body" name="body" class="form-control" required>

                                    <label for="users" class="mt-3">Pilih Pengguna:</label>
                                    <input type="text" id="searchUser" class="form-control mb-3"
                                        placeholder="Cari pengguna berdasarkan nama/nomor antrean...">

                                    <select id="users" name="users[]" class="form-control" multiple>
                                        @foreach ($reg as $r)
                                            <option value="{{ $r->id }}">
                                                {{ $r->nama_lengkap }} - ( {{ $r->regist_number }} )
                                            </option>
                                        @endforeach
                                    </select>

                                    <div class="form-check mt-3">
                                        <input type="checkbox" class="form-check-input" id="sendAllUsers"
                                            name="sendAllUsers" value="1">
                                        <label class="form-check-label" for="sendAllUsers">Kirim ke Semua
                                            Pengguna</label>
                                    </div>
                                    <input type="hidden" name="sendAllUsers" value="0">
                                </div>

                                <div class="d-flex justify-content-end mt-3">
                                    <button type="submit" class="btn btn-primary btn-lg">Kirim Notifikasi</button>
                                </div>
                            </form>
                        </div>

                        <script>
                            document.getElementById('searchUser').addEventListener('input', function() {
                                var searchTerm = this.value.toLowerCase();
                                var options = document.querySelectorAll('#users option');

                                options.forEach(function(option) {
                                    var text = option.textContent.toLowerCase();
                                    option.style.display = text.includes(searchTerm) ? 'block' : 'none';
                                });
                            });

                            document.getElementById('sendAllUsers').addEventListener('change', function() {
                                var usersSelect = document.getElementById('users');
                                // Jika checkbox dicentang, pilih semua opsi
                                if (this.checked) {
                                    for (var option of usersSelect.options) {
                                        option.selected = true;
                                    }
                                } else {
                                    // Jika checkbox tidak dicentang, hapus semua pilihan
                                    for (var option of usersSelect.options) {
                                        option.selected = false;
                                    }
                                }
                            });
                        </script>
                    @endif
                </div>
            </div>
        </div>
</x-DashGlobeLayout>
