@if (session()->has('success'))
    <script>
        Swal.fire({
            title: "Berhasil!",
            html: '{{ session('success') }}',
            icon: "success",
            confirmButtonText: "Okey",
            customClass: {
                confirmButton: "btn btn-success"
            },
            buttonsStyling: false
        });
    </script>
@elseif ($errors->any())
    <script>
        Swal.fire({
            title: "Gagal!",
            text: "{{ session('failed') }}",
            icon: "error",
            confirmButtonText: "Okey",
            customClass: {
                confirmButton: "btn btn-danger"
            },
            buttonsStyling: false
        });
    </script>
@endif
