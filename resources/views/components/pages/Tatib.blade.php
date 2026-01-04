<x-GlobalLayout :title="$title ?? ''">
    <x-Hero :title="$title ?? ''"/>
    <div class="container">
        <div class="container section-title" data-aos="fade-up">
            <span>TATA TERTIB SANTRI <br></span>
            <h2>TATA TERTIB SANTRI </h2>
        </div><!-- End Section Title -->
        <div class="row gy-4">
            <div class="col-lg-12 content" data-aos="fade-up" data-aos-delay="200">
                <h5>- Point A</h5>
                <img style="width: 100%" src="{{ asset('assets/img/tatib/tatib-a.jpg') }}" alt="">
                <h5>- Point B</h5>
                <img style="width: 100%" src="{{ asset('assets/img/tatib/tatib-b.jpg') }}" alt="">
                <h5>- Point C</h5>
                <img style="width: 100%" src="{{ asset('assets/img/tatib/tatib-c.jpg') }}" alt="">
            </div>
        </div>
    </div>
</x-GlobalLayout>
