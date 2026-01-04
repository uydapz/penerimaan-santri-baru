<script>
    // Inisialisasi chart
    var options = {
        chart: {
            type: 'line',
            height: 350
        },
        series: [{
            name: 'Jumlah',
            data: []
        }],
        xaxis: {
            categories: []
        }
    };

    var chart = new ApexCharts(document.querySelector("#chart"), options);
    chart.render();

    // Fungsi untuk mendapatkan data dari API dan memperbarui chart
    function fetchChartData() {
        fetch('/api/data-santri')
            .then(response => response.json())
            .then(data => {
                chart.updateOptions({
                    series: [{
                        name: 'Jumlah',
                        data: data.data
                    }],
                    xaxis: {
                        categories: data.labels
                    }
                });
            })
            .catch(error => console.error('Error fetching chart data:', error));
    }

    fetchChartData();
    setInterval(fetchChartData, 3000);

    //revenue chart
    var donutChartOptions = {
        chart: {
            type: 'donut',
            height: 350,
            toolbar: {
                show: true, // Menampilkan toolbar
                tools: {
                    download: true, // Menampilkan tombol download
                },
            },
        },
        series: [],
        labels: [],
        colors: ['#1E90FF', '#32CD32'],
        tooltip: {
            y: {
                formatter: function(val) {
                    const numericVal = parseFloat(val);
                    return 'Rp ' + numericVal.toLocaleString('id-ID');
                }
            }
        },
        plotOptions: {
            pie: {
                donut: {
                    size: '60%' // Menyesuaikan ukuran donut
                }
            }
        }
    };


    // Mengambil data dari API dan mengatur chart
    fetch('/api/payment-growth')
        .then(response => response.json())
        .then(data => {
            // Set series dan labels dengan data dari API
            donutChartOptions.series = [
                parseFloat(data.series[0].data[0].replace(/[^\d.-]/g, '')), // Pembayaran Non Formal
                parseFloat(data.series[1].data[0].replace(/[^\d.-]/g, '')) // Pembayaran Formal
            ];
            donutChartOptions.labels = data.labels; // Set labels (kategori)

            // Membuat chart dengan data yang telah dimuat
            var donutChart = new ApexCharts(document.querySelector("#donutChart"), donutChartOptions);
            donutChart.render(); // Render chart
        })
        .catch(error => {
            console.error('Error fetching data:', error);
        });


    //total revenue
    fetch('/api/payment-growth')
        .then(response => response.json())
        .then(data => {
            // Ambil angka mentah dari API untuk Pembayaran Non Formal dan Formal
            let nonFormalAmount = parseInt(data.series[0].data[0].replace(/[^\d.-]/g, '')); // Pembayaran Non Formal
            let formalAmount = parseInt(data.series[1].data[0].replace(/[^\d.-]/g, '')); // Pembayaran Formal

            // Jumlahkan angka-angka tersebut
            let totalRevenue = nonFormalAmount + formalAmount;

            // Format angka total revenue menjadi Rupiah
            let formattedTotalRevenue = 'Rp ' + totalRevenue.toLocaleString('id-ID');

            // Tampilkan hasil format di elemen <h3>
            document.getElementById('totalRevenue1').textContent = formattedTotalRevenue;
            document.getElementById('totalRevenue2').textContent = formattedTotalRevenue;
        })
        .catch(error => {
            console.error('Error fetching data:', error);
        });
</script>
