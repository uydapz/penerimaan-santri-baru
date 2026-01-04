<x-DashGlobeLayout :title="$title ?? ''">
    <x-ModTeilPay :reg="$reg" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <style>
        .table th {
            background-color: #007bff;
            color: white;
            text-align: center;
            padding: 12px;
        }

        .table td {
            vertical-align: middle;
            padding: 10px;
        }

        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_paginate {
            float: right;
            margin-bottom: 10px;
        }

        .filter-container {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .card-header {
            font-size: 18px;
            padding: 15px;
        }

        .table-container {
            padding: 20px;
        }
    </style>
    <div class="container mt-4">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white text-center fw-bold">Santri Tetap</div>
            <div class="card-bodytable-container">
                <a href="{{ route('export.santri') }}" class=" text-right m-2 btn btn-success">
                    <i class="fa fa-file-excel"></i> Download Excel
                </a>
                <div class="table-responsive m-3">
                    <table id="multi-filter-select" class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th style="color:#fff;">No.</th>
                                <th style="color:#fff;">No Registrasi</th>
                                <th style="color:#fff;">Nama Lengkap</th>
                                <th style="color:#fff;">Jenis Kelamin</th>
                                <th style="color:#fff;">Nomor telepon</th>
                                <th style="color:#fff;">Tempat & Tanggal Lahir</th>
                                <th style="color:#fff;">Alamat</th>
                                <th style="color:#fff;">Nama Ayah</th>
                                <th style="color:#fff;">Nik Ayah</th>
                                <th style="color:#fff;">KTP</th>
                                <th style="color:#fff;">KK</th>
                                <th style="color:#fff;">Completed Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reg as $index => $r)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td class="text-center">{{ $r->regist_number }}</td>
                                    <td>{{ $r->nama_lengkap }}</td>
                                    <td>{{ $r->jenis_kelamin }}</td>
                                    <td>
                                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', $r->nomor_telepon) }}">
                                            {{ preg_replace('/^0/', '62', $r->nomor_telepon) }}
                                        </a>
                                    </td>
                                    <td>{{ $r->tempat_lahir }},
                                        {{ \Carbon\Carbon::parse($r->tanggal_lahir)->format('d-m-Y') }}</td>
                                    <td>{{ $r->jalan_dusun }}, {{ $r->desa_kelurahan }},
                                        {{ $r->kecamatan }}, {{ $r->kabupaten_kota }},
                                        {{ $r->provinsi }}, {{ $r->kode_pos }}</td>
                                    <td>{{ $r->nama_ayah }}</td>
                                    <td>{{ $r->nik_ayah }}</td>
                                    <td><img src="{{ Storage::url($r->fileKTP) }}" alt="KTP" width="50%"></td>
                                    <td><img src="{{ Storage::url($r->fileKK) }}" alt="KK" width="50%"></td>
                                    <td>
                                        <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#modalDetail{{ $r->id }}">
                                            Check Disini
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th style="color:#fff;">No.</th>
                                <th style="color:#fff;">No Registrasi</th>
                                <th style="color:#fff;">Nama Lengkap</th>
                                <th style="color:#fff;">Jenis Kelamin</th>
                                <th style="color:#fff;">Nomor telepon</th>
                                <th style="color:#fff;">Tempat & Tanggal Lahir</th>
                                <th style="color:#fff;">Alamat</th>
                                <th style="color:#fff;">Nama Ayah</th>
                                <th style="color:#fff;">Nik Ayah</th>
                                <th style="color:#fff;">KTP</th>
                                <th style="color:#fff;">KK</th>
                                <th style="color:#fff;">Completed Data</th>
                            </tr>
                        </tfoot>
                    </table>
                    <div class="d-flex justify-content-end mt-3">
                        {{ $reg->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            let table = $('#multi-filter-select').DataTable({
                "paging": false, // Matikan pagination DataTables
                "info": false, // Matikan info jumlah data
                "language": {
                    "search": "Cari:",
                    "lengthMenu": "Tampilkan _MENU_ data",
                    "paginate": {
                        "first": "Awal",
                        "last": "Akhir",
                        "next": "›",
                        "previous": "‹"
                    }
                }
            });

            $('#filter-nama').on('keyup', function() {
                table.column(1).search(this.value).draw();
            });

            $('#filter-status').on('change', function() {
                table.column(2).search(this.value).draw();
            });

            // Saat input keterangan berubah
            $('.keterangan-input').on('keyup', function() {
                let registrationId = $(this).data('id'); // Pastikan ini adalah registrations_id
                let keterangan = $(this).val();
                updatePayment(registrationId, keterangan, null);
            });

            // Saat checkbox konfirmasi berubah
            $('.konfirmasi-radio').on('change', function() {
                let registrationId = $(this).data('id'); // Pastikan ini adalah registrations_id
                let konfirmasi = $(this).is(':checked') ? 1 : 0;
                updatePayment(registrationId, null, konfirmasi);
            });

            function updatePayment(registrationId, keterangan, konfirmasi) {
                $.ajax({
                    url: "{{ route('payment.update') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        registrations_id: registrationId, // Pastikan ini adalah registrations_id
                        keterangan: keterangan,
                        konfirmasi: konfirmasi
                    },
                    success: function(response) {
                        console.log(response.success);
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            }
        });
    </script>
</x-DashGlobeLayout>
