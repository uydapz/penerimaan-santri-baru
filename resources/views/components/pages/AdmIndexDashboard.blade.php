<div class="row">
    <div class="col-lg-8 mb-4 order-0">
        <div class="card">
            <div class="d-flex align-items-end row">
                <div class="col-sm-7">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Selamat Datang {{ auth()->user()->name }}! 🎉</h5>
                        <p class="mb-4">
                            <span class="fw-bold">{{ number_format($persentase, 2) }}%</span> pendaftar <span
                                class="{{ $status == 'meningkat' ? 'text-success' : 'text-danger' }}">{{ $status }}</span>
                            ,dihitung dari hari sebelumnya.
                        </p>
                    </div>
                </div>
                <div class="col-sm-5 text-center text-sm-left">
                    <div class="card-body pb-0 px-0 px-md-4">
                        <img src="{{ asset('admassets/img/illustrations/bg.webp') }}" height="140"
                            data-app-light-img="{{ asset('admassets/img/illustrations/bg.webp') }}" />
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-4 order-1">
        <div class="row">
            <div class="col-lg-6 col-md-12 col-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <i class="fa fa-chart-line" style="font-size: 30px;"></i>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Profit</span>
                        <h6 class="card-title text-nowrap mb-1 text-success" id="totalRevenue1">Load data..</h6>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <i class="fa fa-users" style="font-size: 30px;"></i>
                            </div>
                        </div>
                        <h6 class="card-title text-nowrap mb-1 text-warning">{{ $countReg }}</h6>
                        <span>Santri daftar </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Total Revenue -->
    <div class="col-12 col-lg-8 order-2 order-md-3 order-lg-2 mb-4">
        <div class="card">
            <div class="row row-bordered g-0">
                <div class="col-md-8">
                    <h5 class="card-header m-0 me-2 pb-3">Total Revenue</h5>
                    <div id="chart"></div>

                    <script>
                        var options = {
                            chart: {
                                type: 'bar',
                                height: 350
                            },
                            series: [{
                                name: 'Jumlah',
                                data: [10, 40, 25, 50, 30, 45]
                            }],
                            xaxis: {
                                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun']
                            }
                        };

                        var chart = new ApexCharts(document.querySelector("#chart"), options);
                        chart.render();
                    </script>

                </div>
                <div class="col-md-4">
                    <div id="growthChart"></div>
                    <div class="text-center fw-semibold pt-3 mb-2">Pendaftar <span
                            class="{{ $status == 'meningkat' ? 'text-success' : 'text-danger' }}">{{ $status }}</span>
                        <br> sebanyak {{ number_format($persentase, 2) }}%
                    </div>
                    <img src="{{ asset('assets/img/icon.webp') }}" style="opacity: 0.1 ;" alt="">
                </div>
            </div>
        </div>
    </div>
    <!--/ Total Revenue -->
    <div class="col-12 col-md-8 col-lg-4 order-3 order-md-2">
        <div class="row">
            <div class="col-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <i class="fa fa-signature" style="font-size: 30px;"></i>
                            </div>
                        </div>
                        <h6 class="card-title text-nowrap mb-1 text-danger">{{ $countNotifPay }} Pembayaran</h6>
                        <span class="d-block mb-1">Belum diverifikasi</span>
                    </div>
                </div>
            </div>

            <div class="col-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <i class="fa fa-user-check" style="font-size: 30px;"></i>
                            </div>
                        </div>
                        <h6 class="card-title text-nowrap mb-1 text-success">{{ $countFixed }}</h6>
                        <span class="d-block mb-1">Santri Baru Tetap</span>
                    </div>
                </div>
            </div>

            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between flex-wrap gap-3">
                            <div class="d-flex flex-column align-items-start justify-content-between">
                                <div class="card-title">
                                    <h5 class="text-nowrap mb-1">Laporan Keuangan</h5>
                                    <span class="badge bg-label-warning rounded-pill">Year 2021</span>
                                </div>
                                <div class="mt-auto">
                                    <h6 id="totalRevenue2">Loading...</h6>
                                </div>
                            </div>
                            <div id="donutChart"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<x-Apiarea />
