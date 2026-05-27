<header class="sticky top-0 z-50 backdrop-blur-xl bg-white/80 border-b border-slate-200/60">
  <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between gap-4">
    <a href="#home" class="flex items-center gap-3">
      <div class="w-12 h-12 flex items-center justify-center">
        <img src="NEO-LEARNING-INITIATIVE.png" alt="Neo Learning Initiative logo" class="w-12 h-12 object-contain rounded-2xl shadow-lg" loading="lazy" />
      </div>
      <div>
        <p class="text-base font-semibold text-slate-900">Neo Learning Initiative</p>
        <p class="text-sm text-slate-500">Youth Empowerment & Education</p>
      </div>
    </a>

    <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-700">
      <a href="#home" class="transition hover:text-slate-900">Home</a>
      <a href="#about" class="transition hover:text-slate-900">About Us</a>
      <a href="#services" class="transition hover:text-slate-900">Services</a>
      <a href="#donate" class="transition hover:text-slate-900">Donate</a>
      <a href="#contact" class="transition hover:text-slate-900">Contact</a>
    </nav>

    <div class="md:hidden">
      <button id="mobile-menu-button" class="inline-flex items-center justify-center rounded-full bg-slate-900/95 p-3 text-white shadow-lg shadow-slate-900/20">
        <span class="sr-only">Open menu</span>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
          <path fill-rule="evenodd" d="M3 5h14a1 1 0 010 2H3a1 1 0 010-2zm0 4h14a1 1 0 010 2H3a1 1 0 010-2zm0 4h14a1 1 0 010 2H3a1 1 0 010-2z" clip-rule="evenodd" />
        </svg>
      </button>
    </div>
  </div>

  <div id="mobile-menu" class="hidden border-t border-slate-200/60 bg-white/95 md:hidden">
    <div class="max-w-7xl mx-auto px-6 py-4 space-y-3 text-sm font-medium text-slate-700">
      <a href="#home" class="block transition hover:text-slate-900">Home</a>
      <a href="#about" class="block transition hover:text-slate-900">About Us</a>
      <a href="#services" class="block transition hover:text-slate-900">Services</a>
      <a href="#donate" class="block transition hover:text-slate-900">Donate</a>
      <a href="#contact" class="block transition hover:text-slate-900">Contact</a>
    </div>
  </div>
</header>

<script>
  const menuButton = document.getElementById('mobile-menu-button');
  const mobileMenu = document.getElementById('mobile-menu');
  if (menuButton) {
    menuButton.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
    });
  }
</script>
