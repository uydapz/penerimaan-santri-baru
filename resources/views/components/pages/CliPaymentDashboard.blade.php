<x-Alert />
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 20px;
    }

    .card {
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
        padding: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    th,
    td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }

    th {
        background-color: #f2f2f2;
    }

    .total {
        font-weight: bold;
        background-color: #e0e0e0;
    }

    .rekening-box button:hover {
        background-color: #0056b3;
    }

    .upload-box:hover {
        background-color: #e7f3fe;
    }

    .btn-success:hover {
        background-color: #218838;
    }

    .rekening-box {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
    }

    .upload-box {
        border: 2px dashed #ccc;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        margin-top: 10px;
    }

    .preview-image {
        display: none;
        margin-top: 10px;
        max-width: 100%;
    }
</style>
@if (auth()->user()->fams->pay->bukti_tf == null && auth()->user()->fams->pay->status_payment == 0)
    @if (auth()->user()->fams->jenjang_pendidikan != 'Non Formal')
        <div class="card">
            <h5 class="text-center">Biaya Pendidikan ({{ auth()->user()->fams->jenjang_pendidikan }})</h5>
            <table>
                <tr>
                    <th>No.</th>
                    <th>Jenis Biaya</th>
                    <th>Nominal</th>
                </tr>
                <tr>
                    <td>1</td>
                    <td>Pendaftaran</td>
                    <td>Rp. 100.000</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Daftar Ulang</td>
                    <td>Rp. 100.000</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Perlengkapan Santri</td>
                    <td>Rp. 1.720.000</td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Syahriyah (Awal Bulan Masuk)</td>
                    <td>Rp. 610.000</td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>Uang Gedung</td>
                    <td>Rp. 1.500.000</td>
                </tr>
                <tr class="total">
                    <td colspan="2">Total Biaya Keseluruhan</td>
                    <td>Rp. 4.030.000</td>
                </tr>
            </table>
        </div>
    @else
        <div class="card">
            <h5 class="text-center">Biaya Pendidikan (Non Formal)</h5>
            <table>
                <tr>
                    <th>No.</th>
                    <th>Jenis Biaya</th>
                    <th>Nominal</th>
                </tr>
                <tr>
                    <td>1</td>
                    <td>Pendaftaran</td>
                    <td>Rp. 100.000</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Daftar Ulang</td>
                    <td>Rp. 100.000</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Perlengkapan Santri</td>
                    <td>Rp. 1.720.000</td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Syahriyah (Awal Bulan Masuk)</td>
                    <td>Rp. 575.000</td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>Uang Gedung</td>
                    <td>Rp. 1.500.000</td>
                </tr>
                <tr class="total">
                    <td colspan="2">Total Biaya Keseluruhan</td>
                    <td>Rp. 3.995.000</td>
                </tr>
            </table>
        </div>
    @endif
@endif

@if (auth()->user()->fams->pay->bukti_tf == null)
    <form action="{{ route('payment.upbukti', optional(auth()->user()->fams)->id) }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <input type="hidden" name="registration_id" value="{{ auth()->user()->fams->id }}">

        <div class="card" style="border-radius: 10px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">
            <h5 class="text-center" style="color: #333; margin-bottom: 20px;">Rekening Pembayaran</h5>
            <p style="text-align: center; font-weight: bold;">BRI - A.N PPSQ Asy Syadzili</p>
            <div class="rekening-box"
                style="display: flex; justify-content: center; align-items: center; background-color: #e7f3fe; border-radius: 5px; padding: 10px;">
                <span id="rekening"
                    style="font-weight: bold; font-size: 1.2rem; color: #000000;">364201000026564</span>
                <button type="button" onclick="copyRekening()"
                    style="margin-left: 10px; background-color: #0855a8; color: white; border: none; border-radius: 5px; padding: 5px 10px; cursor: pointer; transition: background-color 0.3s;">
                    📋
                </button>
            </div>

            <div class="mt-4">
                <h6 class="text-center" style="color: #555;">Upload Bukti Pembayaran</h6>
                <div class="upload-box" onclick="document.getElementById('buktiUpload').click()"
                    style="padding: 20px; text-align: center; cursor: pointer; border-radius: 5px; background-color: #f9f9f9; transition: background-color 0.3s;">
                    <p style="font-size: 1.5rem; color: #000000;">Klik atau Drag & Drop</p>
                    <p class="text-muted">Format: JPG,JPEG, PNG (Max: 2MB)</p>
                    <input type="file" id="buktiUpload" name="bukti_tf" accept="image/*" style="display: none"
                        onchange="previewImage(event)">
                    <img id="preview" class="preview-image"
                        style="display: none; margin-top: 10px; max-width: 100%; border-radius: 5px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);">
                </div>
            </div>

            <div class="mt-3 text-center">
                <button type="submit" class="btn btn-success"
                    style="background-color: #28a745; color: white; border: none; border-radius: 5px; padding: 10px 20px; cursor: pointer; transition: background-color 0.3s;">
                    Kirim Bukti
                </button>
            </div>
        </div>
    </form>
@elseif (auth()->user()->fams->pay->bukti_tf != null && auth()->user()->fams->pay->status_payment == 1)
    <div class="card p-3" style="border-radius: 15px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); overflow: hidden;">
        <div class="row align-items-center">
            <div class="col-md-4 text-center">
                <img src="{{ secure_asset(asset('storage/' . auth()->user()->fams->pay->bukti_tf)) }}"
                    alt="Bukti Transfer" style="width: 100%; border-radius: 10px;">
            </div>
            <div class="col-md-8 text-center">
                <h5 id="success" class="text-success fw-bold mb-2"
                    style="opacity: 0; transform: scale(0.5); transition: all 0.5s ease-in-out;">
                    <i class="fa fa-check-circle" style="font-size: 1.5rem;"></i> Pembayaran Diverifikasi!
                </h5>

                <script>
                    setTimeout(() => {
                        let successMsg = document.getElementById("success");
                        successMsg.style.opacity = "1";
                        successMsg.style.transform = "scale(1)";
                    }, 500);
                </script>

                <p class="text-muted mb-3">Terima kasih! Pembayaran Anda telah berhasil diverifikasi, Data Peserta Masuk
                    Dalam Daftar Santri Tetap. Jika ada kendala,
                    silakan hubungi admin keuangan.</p>
                    <a href="https://wa.me/6285600050080" class="btn btn-success px-4 py-2"
                    style="border-radius: 25px; font-weight: 500; transition: 0.3s;">
                    <i class="fa fa-whatsapp me-1"></i> Chat Admin
                </a>
            </div>
        </div>
    </div>
@else
    <div class="card p-3" style="border-radius: 15px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); overflow: hidden;">
        <div class="row align-items-center">
            <div class="col-md-4 text-center">
                <img src="{{ secure_asset(asset('storage/' . auth()->user()->fams->pay->bukti_tf)) }}"
                    alt="Bukti Transfer" style="width: 100%; border-radius: 10px;">
            </div>
            <div class="col-md-8 text-center">
                <h5 class="text-primary fw-bold mb-2">
                    <i class="fa fa-cog fa-spin"></i> Sedang diproses...
                </h5>
                <h5 class="text-muted mb-3">Hubungi Admin Keuangan Jika 2x24 Jam Data Belum Diproses, Mohon Bersabar
                </h5>
                <a href="https://wa.me/6285600050080" class="btn btn-primary px-4 py-2"
                    style="border-radius: 25px; font-weight: 500; transition: 0.3s;">
                    <i class="fa fa-whatsapp me-1"></i> Chat Admin
                </a>
            </div>
        </div>
    </div>
@endif

<script>
    function copyRekening() {
        var rekening = document.getElementById("rekening").textContent;
        navigator.clipboard.writeText(rekening);
        Swal.fire({
            title: "Done!",
            html: 'No Rekening ' + rekening + ' telah disalin ke clipboard',
            icon: "success",
            confirmButtonText: "Okey",
            customClass: {
                confirmButton: "btn btn-success"
            },
            buttonsStyling: false
        });
    }

    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function() {
            var output = document.getElementById('preview');
            output.src = reader.result;
            output.style.display = "block";
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
