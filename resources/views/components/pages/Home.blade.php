<x-GlobalLayout :title="$title ?? ''">
    <x-Hero />
    <x-Alert/>
    <!-- About Section -->
    <section id="about" class="about section">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <span>Tentang Kami<br></span>
            <h2>Tentang PPSQ Asy-Syadzili 1</h2>
            <p>Pondok Pesantren Salaf Qur'an (PPSQ) Asy-Syadzili 1 merupakan lembaga pendidikan berbasis tahfidz Qur'an.
            </p>
        </div><!-- End Section Title -->

        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-6 position-relative align-self-start" data-aos="fade-up" data-aos-delay="100">
                    <img src="assets/img/ppsq.jpg" class="img-fluid" alt="">
                    <iframe width="100%" height="315"
                        src="https://www.youtube.com/embed/0HXTkQgQq5A?si=l4HjUrzDar61lq39" frameborder="0"
                        allowfullscreen></iframe>
                </div>
                <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="200">
                    <h3>Membumikan Al-Qur'an, Melangitkan Manusia</h3>
                    <p class="fst-italic">
                        PPSQ Asy-Syadzili 1 berlandaskan ahlussunnah wal jama'ah an Nahdliyyah dengan program unggulan.
                    </p>
                    <ul>
                        <li><i class="bi bi-check2-all"></i> <span>Madrasah Diniyah sebagai dasar ilmu keislaman.</span>
                        </li>
                        <li><i class="bi bi-check2-all"></i> <span>Tahfidz Qur'an 30 juz dengan sanad bersambung.</span>
                        </li>
                        <li><i class="bi bi-check2-all"></i> <span>Qiro'at Sab'ah dan 'Asyrah untuk pemahaman
                                mendalam.</span></li>
                    </ul>
                    <p>
                        PPSQ Asy-Syadzili 1 didirikan oleh KH. Ahmad Syadzili Muhdlor dan kini diasuh oleh Abuya KH.
                        Abdul Mun'im Syadzili. Hingga kini, telah mencetak ribuan santri yang hafal Al-Qur'an dengan
                        sanad yang bersambung hingga kepada Rasulullah SAW.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- /About Section -->

    <!-- Call To Action Section -->
    <section id="call-to-action" class="call-to-action section accent-background">

        <div class="container">
            <div class="row justify-content-center" data-aos="zoom-in" data-aos-delay="100">
                <div class="col-xl-10">
                    <div class="text-center">
                        <h3>Lebih Dekat Dengan Kami</h3>
                        <p>"Temukan lebih banyak tentang kami dan lebih dekat dengan mengunjungi website kami. Semua
                            informasi, layanan, serta kabar terbaru tersedia hanya dengan satu klik!"</p>
                        <a class="cta-btn" href="https://santripasir.id">Kunjungi</a>
                    </div>
                </div>
            </div>
        </div>

    </section>
    <!-- /Call To Action Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <span>Contact</span>
            <h2>Contact</h2>
            <p>Kontak personal untuk menanyakan segala bentuk pertanyaan mengenai pesantren</p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row gy-4">

                <div class="col-lg-5">

                    <div class="info-wrap">
                        <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                            <i class="bi bi-geo-alt flex-shrink-0"></i>
                            <div>
                                <h3>Alamat</h3>
                                <p>Jl. Sumber Pasir No.99A, Krajan, Sumberpasir, Kec. Pakis, Kabupaten Malang, Jawa
                                    Timur 65154</p>
                            </div>
                        </div>
                        <div id="map" style="height: 400px;"></div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <form action="#" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
                        <div class="row gy-4">

                            <div class="col-md-12">
                                <label for="name" class="pb-2">Nama</label>
                                <input type="text" name="name" id="name" class="form-control" required>
                            </div>
                            <div class="col-md-12">
                                <label for="message" class="pb-2">Pesan</label>
                                <textarea class="form-control" name="message" rows="10" id="message" required></textarea>
                            </div>

                            <div class="col-md-12 text-center">
                                <button type="button" class="btn btn-success" id="form-submit">Send Message</button>
                            </div>

                        </div>
                    </form>
                </div><!-- End Contact Form -->
                <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        document.getElementById("form-submit").addEventListener("click", function() {
                            const name = document.getElementById("name").value;
                            const message = document.getElementById("message").value;

                            const whatsappUrl =
                                `https://wa.me/62816554645?text=Nama:%20${encodeURIComponent(name)}%0APesan:%20${encodeURIComponent(message)}`;
                            window.location.href = whatsappUrl;
                        });
                    });


                    document.addEventListener('DOMContentLoaded', function() {
                        // Inisialisasi peta
                        var map = L.map('map').setView([-7.9718376, 112.7392849], 10);

                        // Tambahkan layer peta (OpenStreetMap)
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                        }).addTo(map);

                        // Tambahkan marker (opsional)
                        L.marker([-7.9718376, 112.7392849]).addTo(map)
                            .bindPopup('PPSQ Asy-Syadzili')
                            .openPopup();
                    });
                </script>
            </div>

        </div>

    </section>
    <!-- /Contact Section -->
</x-GlobalLayout>
