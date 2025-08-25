@extends('layout.main')

@section('tittle', 'Welcome to OnlyCars Community')

@section('content')
    <!-- Hero Section -->
    <section class="relative h-screen bg-cover bg-center" 
        style="background-image: url('{{ asset('img/photo-1580654712603-eb43273aff33.jpg') }}'); background-size: cover; background-position: center;">
        
        <!-- Overlay Transparan -->
        <div class="absolute inset-0 bg-black opacity-40"></div>

        <!-- Konten -->
        <div class="relative z-10 flex flex-col items-center justify-center h-full text-center text-white px-4">
            <h1 class="text-4xl md:text-6xl font-bold">Welcome to OnlyCars Community</h1>
            <p class="text-lg md:text-xl mt-4 max-w-2xl">
                OnlyCars adalah komunitas pecinta mobil dan motor, tempat berbagi informasi, tips, serta inspirasi seputar dunia otomotif. 
                Bersama kami, temukan teman satu hobi dan perluas wawasanmu tentang kendaraan impian.
            </p>

            <!-- Panah ke bawah -->
            <a href="#about" class="mt-10 animate-bounce">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </a>
        </div>
    </section>

   <!-- About Section -->
<section id="about" class="py-16 bg-gray-100">
    <div class="container mx-auto flex flex-col md:flex-row items-center gap-12 px-6">
        
        <!-- Slideshow Gambar -->
        <div class="flex-1 relative" data-aos="fade-right">
            <div id="about-slider" class="relative w-[500px] h-72 mx-auto overflow-hidden rounded-lg shadow-lg">
                <img src="{{ asset('img/0x0.jpg') }}" class="absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-700">
                <img src="{{ asset('img/3149481595.jpg') }}" class="absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-700">
                <img src="{{ asset('img/a_images.jpeg') }}" class="absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-700">
                <img src="{{ asset('img/a_racing-motor-200cc-small-displacement46518876378.jpg') }}" class="absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-700">
                <img src="{{ asset('img/IMG-20230211-WA0006.jpg') }}" class="absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-700">
                <img src="{{ asset('img/team-ngide-lampung1.jpg') }}" class="absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-700">
                <img src="{{ asset('img/WhatsApp-Image-2023-12-27-at-08.34.48-1.jpg') }}" class="absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-700">
            </div>
        </div>

        <!-- Teks -->
        <div class="flex-1" data-aos="fade-left">
            <h2 class="text-3xl font-bold mb-4 text-black">Tentang Kami</h2>
            <p class="text-lg text-gray-700 mb-4">
                OnlyCars adalah komunitas otomotif yang didirikan untuk menghubungkan para pecinta kendaraan motor dan mobil.  
                Kami rutin mengadakan gathering, touring, dan berbagi informasi seputar dunia otomotif.
            </p>
            <p class="text-lg text-gray-700">
                Bergabunglah dengan kami dan nikmati pengalaman berkendara yang lebih seru bersama anggota komunitas dari berbagai daerah.
            </p>
        </div>
    </div>
</section>

<!-- Event Section -->
<section id="event" class="py-20 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
    <!-- Text -->
    <div data-aos="fade-right">
      <h2 class="text-3xl font-bold mb-4 text-black">Event Komunitas</h2>
      <p class="text-lg text-gray-700 mb-6">
        OnlyCars sering mengadakan event seru, mulai dari kopdar komunitas, touring, hingga pameran motor dan mobil. 
        Event ini menjadi ajang berkumpul dan berbagi pengalaman antar anggota.
      </p>
      <a href="/events" class="inline-block bg-blue-600 hover:bg-blue-500 text-white px-6 py-3 rounded-lg shadow-md transition">
        Show More
      </a>
    </div>
    <!-- Image -->
    <div data-aos="fade-left" class="flex justify-center">
      <img src="img/603abf63-e006-490f-8585-c642812bcd8e.png" alt="Event" class="rounded-xl shadow-lg w-full md:w-[500px]">
    </div>
  </div>
</section>

<!-- Gallery Section -->
<section id="gallery" class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
    <!-- Image -->
    <div data-aos="fade-right" class="flex justify-center order-1 md:order-none">
      <img src="img/06a28f4f-fd8c-4590-97a9-194deb9ba866.png" alt="Gallery" class="rounded-xl shadow-lg w-full md:w-[500px]">
    </div>
    <!-- Text -->
    <div data-aos="fade-left">
      <h2 class="text-3xl font-bold mb-4 text-black">Galeri Komunitas</h2>
      <p class="text-lg text-gray-700 mb-6">
        Dokumentasi keseruan komunitas kami bisa kamu lihat di galeri. Dari foto touring, gathering, hingga showcase kendaraan anggota.
      </p>
      <a href="/galeri" class="inline-block bg-blue-600 hover:bg-blue-500 text-white px-6 py-3 rounded-lg shadow-md transition">
        Show More
      </a>
    </div>
  </div>
</section>

<!-- Merchandise Section -->
<section id="merchandise" class="py-20 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
    <!-- Text -->
    <div data-aos="fade-right">
      <h2 class="text-3xl font-bold mb-4 text-black">Merchandise</h2>
      <p class="text-lg text-gray-700 mb-6">
        Dukung komunitas OnlyCars dengan merchandise eksklusif kami! Tersedia kaos, jaket, dan aksesoris yang bisa jadi identitas kebanggaanmu.
      </p>
      <a href="/merchandise" class="inline-block bg-blue-600 hover:bg-blue-500 text-white px-6 py-3 rounded-lg shadow-md transition">
        Show More
      </a>
    </div>
    <!-- Image -->
    <div data-aos="fade-left" class="flex justify-center">
      <img src="img/603abf63-e006-490f-8585-c642812bcd8e.png" alt="Merchandise" class="rounded-xl shadow-lg w-full md:w-[500px]">
    </div>
  </div>
</section>



<!-- Script Slider -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const slides = document.querySelectorAll("#about-slider img");
    let index = 0;

    setInterval(() => {
        slides[index].classList.remove("opacity-100");
        slides[index].classList.add("opacity-0");

        index = (index + 1) % slides.length;

        slides[index].classList.remove("opacity-0");
        slides[index].classList.add("opacity-100");
    }, 3000); // 1000ms = 1 detik
});


</script>

    <!-- CSS Animasi Marquee -->
    <style>
    @keyframes marquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .animate-marquee {
        display: flex;
        width: max-content;
        animation: marquee 20s linear infinite;
    }
    html {
        scroll-behavior: smooth;
    }
    </style>
@endsection
