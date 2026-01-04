 <!-- Hero Section -->
 <section id="hero" class="hero section">

     <div class="container">
         <div class="row gy-4">
             <div class="col-lg-8 order-2 order-lg-1 d-flex flex-column justify-content-center" data-aos="fade-up">
                 <h1>{{ $title ?? 'Penerimaan Santri Baru' }}</h1>
                 <p>PPSQ Asy-Syadzili 1 Tahun Ajaran 2025/2026
                 </p>
                 <div class="d-flex">
                     <a href="https://wa.me/62816554645" class="btn-get-started">Hubungi Kami</a>
                     <a href="https://youtu.be/0HXTkQgQq5A?si=Tsc8r87vmNmi09bl"
                         class="glightbox btn-watch-video d-flex align-items-center"><i
                             class="bi bi-play-circle"></i><span>Sekilas Profil Pesantren</span></a>
                 </div>
             </div>
             <div class="col-lg-4 order-1 order-lg-2 hero-img" data-aos="zoom-out" data-aos-delay="100">
                 <img src="assets/img/icon.webp" class="img-fluid animated" alt="">
             </div>
         </div>
     </div>
     {{-- <script>
        document.addEventListener("DOMContentLoaded", function () {
            if (window.location.pathname !== "/" && window.location.pathname !== "/index.html") {
                let daftarBtn = document.querySelector(".btn-get-started");
                if (daftarBtn) {
                    daftarBtn.setAttribute("href", "/#contact");
                }
            }
        });
    </script> --}}
    
 </section>
 <!-- /Hero Section -->
