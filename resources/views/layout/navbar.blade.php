<nav class="fixed top-0 left-0 w-full z-50 bg-black/90 backdrop-blur-md shadow-md">
  <div class="container mx-auto flex items-center justify-between px-6 py-4">
    <!-- Logo -->
    <a href="/home" class="flex items-center space-x-2">
      <img src="{{ asset('img/channels4_profile-removebg-preview.jpg') }}" 
           alt="Logo" class="h-10 w-auto rounded-full shadow-md">
      <span class="text-xl font-bold tracking-wide text-blue-500">OnlyCars</span>
    </a>

    <!-- Menu Desktop -->
    <ul class="hidden md:flex items-center space-x-8 text-lg font-medium">
      <li>
        <a href="/home" 
           class="relative text-gray-200 hover:text-white transition 
                  after:absolute after:bottom-0 after:left-0 after:h-[2px] 
                  after:w-0 after:bg-blue-400 hover:after:w-full after:transition-all after:duration-300">
          Home
        </a>
      </li>
      <li>
        <a href="/events" 
           class="relative text-gray-200 hover:text-white transition 
                  after:absolute after:bottom-0 after:left-0 after:h-[2px] 
                  after:w-0 after:bg-blue-400 hover:after:w-full after:transition-all after:duration-300">
          Event
        </a>
      </li>
      <li>
        <a href="/galeri" 
           class="relative text-gray-200 hover:text-white transition 
                  after:absolute after:bottom-0 after:left-0 after:h-[2px] 
                  after:w-0 after:bg-blue-400 hover:after:w-full after:transition-all after:duration-300">
          Galeri
        </a>
      </li>
      <li>
        <a href="/merchandise" 
           class="relative text-gray-200 hover:text-white transition 
                  after:absolute after:bottom-0 after:left-0 after:h-[2px] 
                  after:w-0 after:bg-blue-400 hover:after:w-full after:transition-all after:duration-300">
          Merchandise
        </a>
      </li>
    </ul>

    <!-- Tombol Mobile -->
    <button class="md:hidden text-white text-2xl focus:outline-none" id="menu-btn">
      ☰
    </button>
  </div>

  <!-- Menu Mobile -->
  <div class="hidden md:hidden bg-black/95 text-white px-6 py-4 space-y-4" id="menu">
    <a href="/home" class="block hover:text-blue-400 transition">Home</a>
    <a href="/events" class="block hover:text-blue-400 transition">Event</a>
    <a href="/galeri" class="block hover:text-blue-400 transition">Galeri</a>
    <a href="/merchandise" class="block hover:text-blue-400 transition">Merchandise</a>
  </div>
</nav>

<script>
  // Toggle menu mobile
  const btn = document.getElementById('menu-btn');
  const menu = document.getElementById('menu');
  btn.addEventListener('click', () => {
    menu.classList.toggle('hidden');
  });
</script>
