<x-GlobalLayout :title="$title ?? ''">
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>PSB PPSQ | {{ $title ?? 'Login' }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/logo.webp') }}" />
    <link rel="stylesheet" href="{{ asset('admassets/vendor/fonts/boxicons.css') }}" />
    <link rel="stylesheet" href="{{ asset('admassets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('admassets/vendor/css/theme-default.css') }}" />
    <link rel="stylesheet" href="{{ asset('admassets/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('admassets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="{{ asset('admassets/vendor/css/pages/page-auth.css') }}" />
    <script src="{{ asset('admassets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('admassets/js/config.js') }}"></script>
    </head>

    <body>
        <x-Alert />
        <div class="container-xxl authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner">
                <div class="card">
                    <div class="card-body">
                        <div class="app-brand justify-content-center">
                            <a href="{{ url('/') }}" class="app-brand-link gap-2">
                                <span class="app-brand-text demo text-body fw-bolder">PSB PPSQ Asy-Syadzili 1</span>
                            </a>
                        </div>
                        <h4 class="mb-2">Hallo! 👋</h4>
                        <p class="mb-4">Selamat Datang, Lanjutkan dengan data yang telah anda daftarkan!!</p>
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <div class="row">
                                    @foreach ($errors->all() as $index => $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        <form id="formAuthentication" class="mb-3" action="/authanticate" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="login" class="form-label">Nama/Email</label>
                                <input type="text" class="form-control" id="login" name="login"
                                    placeholder="Masukkan Username/Email" required autofocus />
                            </div>
                            <div class="mb-3 form-password-toggle">
                                <label class="form-label" for="password">Password</label>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="password" class="form-control" name="password"
                                        placeholder="********" required />
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                            🤨
                                        </button>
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
                            <button type="submit" class="btn btn-primary d-grid w-100">Sign In</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </body>
</x-GlobalLayout>
