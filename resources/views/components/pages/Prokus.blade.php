<x-GlobalLayout :title="$title ?? ''">
    <x-Hero :title="$title ?? ''" />
    <div class="container">
        <div class="container section-title" data-aos="fade-up">
            <span>{{ $title }}<br></span>
            <h2>{{ $title }}</h2>
        </div><!-- End Section Title -->
        <p style="display: flex; align-items: center; justify-content: space-between; ">
            1. Bahasa Arab (Markazul Lughat)
            Merupakan Program pembelajaran dan pengembangan Bahasa Arab secara percakapan, penulisan dan penerjemahan.
            <br>
            2. Qira’at Sab’ah dan Asyroh Al-Mutawatiroh
            Merupakan Program Pembelajaran dan Kajian Ilmu Qira’at dengan praktek dan pemahamannya.

        </p>
    </div>
</x-GlobalLayout>
