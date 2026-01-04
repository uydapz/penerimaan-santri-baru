<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
<x-ModTeilPay :reg="$reg" />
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
        <div class="card-header bg-primary text-white text-center fw-bold">Verifikasi Pembayaran</div>
        <div class="card-body table-container">
            <div class="table-responsive">
                <div class="filter-container">
                    <input type="text" id="filter-nama" class="form-control m-3" placeholder="Cari Nama">
                    <select id="filter-status" class="form-control m-3">
                        <option value="">Semua</option>
                        <option value="Terkonfirmasi">Terkonfirmasi</option>
                        <option value="Belum Terbayar">Belum Terbayar</option>
                    </select>
                </div>
                <table id="multi-filter-select" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th style="color:#fff;">No.</th>
                            <th style="color:#fff;">No Registrasi</th>
                            <th style="color:#fff;">Detail Pengguna</th>
                            <th style="color:#fff;">Status Pembayaran</th>
                            <th style="color:#fff;">Bukti Pembayaran</th>
                            <th style="color:#fff;">Konfirmasi Pembayaran</th>
                            <th style="color:#fff;">Keterangan</th>
                            <th style="color:#fff;">Accepted</th>
                            <th style="color:#a50707;">Rejected</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reg as $index => $r)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-center">{{ $r->nama_lengkap }}</td>
                                <td>
                                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modalDetail{{ $r->id }}">
                                        Lihat Detail
                                    </button>
                                </td>
                                <td class="text-center">
                                    @if ($r->pay->status_payment == 1 && !empty($r->pay->bukti_tf))
                                        <span class="badge bg-success" style="color:#000;">Dikonfirmasi</span>
                                    @elseif (!empty($r->pay->bukti_tf))
                                        <span class="badge bg-warning" style="color:#000;">Menunggu Konfirmasi</span>
                                    @else
                                        <span class="badge bg-danger" style="color:#000;">Belum transaksi</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if (!empty($r->pay->bukti_tf))
                                        <img src="{{ secure_asset(asset('storage/' . $r->pay->bukti_tf)) }}"
                                            width="70%">
                                    @else
                                        <p class="text-muted">Belum ada bukti</p>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($r->pay->bukti_tf && $r->pay->keterangan == null && $r->pay->status_payment == 1)
                                        <span class="badge bg-success">Lunas</span>
                                    @elseif($r->pay->bukti_tf && $r->pay->status_payment == 0)
                                        <span class="badge bg-warning">Proses</span>
                                    @elseif($r->pay->bukti_tf && $r->pay->keterangan)
                                        <span class="badge bg-primary">Lunas Berketerangan</>
                                        @else
                                            <span class="badge bg-danger">Kosong</span>
                                    @endif
                                </td>
                                <td>
                                    <input type="text" name="keterangan_{{ $r->id }}"
                                        class="form-control keterangan-input" data-id="{{ $r->pay->registrations_id }}"
                                        placeholder="Tambahkan keterangan"
                                        value="{{ old('keterangan_' . $r->id, $r->pay->keterangan) }}">
                                </td>
                                <td class="text-center">
                                    <input type="radio" name="konfirmasi_{{ $r->id }}" value="1"
                                        class="form-check-input konfirmasi-accepted"
                                        data-id="{{ $r->pay->registrations_id }}"
                                        {{ old('konfirmasi_' . $r->id, $r->pay->status_payment) == 1 ? 'checked' : '' }}>
                                </td>
                                <td class="text-center">
                                    <input type="radio" name="hapus_bukti_{{ $r->id }}" value="1"
                                        class="form-check-input konfirmasi-rejected"
                                        data-id="{{ $r->pay->registrations_id }}"
                                        {{ old('hapus_bukti_' . $r->id, $r->pay->status_payment) == 0 ? 'checked' : '' }}>
                                    <form id="delete-form-{{ $r->pay->registrations_id }}"
                                        action="{{ route('payment.destroy', $r->pay->registrations_id) }}"
                                        method="POST" style="display:none;">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="hapus_bukti_tf" value="1">
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th style="color:#fff;">No.</th>
                            <th style="color:#fff;">No Registrasi</th>
                            <th style="color:#fff;">Detail Pengguna</th>
                            <th style="color:#fff;">Status Pembayaran</th>
                            <th style="color:#fff;">Bukti Pembayaran</th>
                            <th style="color:#fff;">Konfirmasi Pembayaran</th>
                            <th style="color:#fff;">Keterangan</th>
                            <th style="color:#fff;">Accepted</th>
                            <th style="color:#a50707;">Rejected</th>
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

        $('.keterangan-input').on('keyup', function() {
            let registrationId = $(this).data('id');
            let keterangan = $(this).val().trim();

            updatePayment(registrationId, keterangan == "" ? null : keterangan, null);
        });

        function updatePayment(registrationId, keterangan, konfirmasi) {
            $.ajax({
                url: "{{ route('payment.update') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    users_id: registrationId,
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

        $('.konfirmasi-accepted').on('change', function() {
            let registrationId = $(this).data('id');
            let rejectedRadio = $(.konfirmasi-rejected[data-id="${registrationId}"]);

            // Nonaktifkan radio button rejected
            rejectedRadio.prop('checked', false).prop('disabled', true);

            Swal.fire({
                title: 'Verifikasi Transaksi?',
                text: "Apakah Anda yakin untuk memverifikasi transaksi ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Verifikasi!',
                cancelButtonText: 'Batal',
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-secondary"
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    updatePayment(registrationId, null, 1);
                    Swal.fire({
                        title: "Berhasil!",
                        text: "Pembayaran telah diverifikasi.",
                        icon: "success",
                        confirmButtonText: "Okey",
                        customClass: {
                            confirmButton: "btn btn-success"
                        },
                        buttonsStyling: false
                    });
                } else {
                    $(this).prop('checked', false);
                    // Jika dibatalkan, aktifkan kembali radio button rejected
                    rejectedRadio.prop('disabled', false);
                    Swal.fire({
                        title: "Dibatalkan!",
                        text: "Verifikasi pembayaran dibatalkan.",
                        icon: "info",
                        confirmButtonText: "Okey",
                        customClass: {
                            confirmButton: "btn btn-info"
                        },
                        buttonsStyling: false
                    });
                }
            });
        });

        $('.konfirmasi-rejected').on('change', function() {
            let registrationId = $(this).data('id');
            let acceptedRadio = $(.konfirmasi-accepted[data-id="${registrationId}"]);

            // Nonaktifkan radio button accepted
            acceptedRadio.prop('checked', false).prop('disabled', true);

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Hapus bukti transaksi secara permanen?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal',
                customClass: {
                    confirmButton: "btn btn-danger",
                    cancelButton: "btn btn-secondary"
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: $('#delete-form-' + registrationId).attr('action'),
                        type: 'POST',
                        data: $('#delete-form-' + registrationId).serialize(),
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: "Berhasil!",
                                    text: response.message,
                                    icon: "success",
                                    confirmButtonText: "Okey",
                                    customClass: {
                                        confirmButton: "btn btn-success"
                                    },
                                    buttonsStyling: false
                                });
                            }
                        }
                    });
                } else {
                    $(this).prop('checked', false);
                    // Jika dibatalkan, aktifkan kembali radio button accepted
                    acceptedRadio.prop('disabled', false);
                    Swal.fire({
                        title: "Dibatalkan!",
                        text: "Penghapusan bukti transfer dibatalkan.",
                        icon: "info",
                        confirmButtonText: "Okey",
                        customClass: {
                            confirmButton: "btn btn-info"
                        },
                        buttonsStyling: false
                    });
                }
            });
        });
    });
</script>