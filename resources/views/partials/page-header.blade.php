@if (is_front_page())
  <!-- Hero Layout for Home Page -->
  <div class="relative overflow-hidden h-screen flex items-center justify-center -mt-18">
    <!-- Background Image -->
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat bg-fixed" style="background-image: url('{{ $heroBackgroundImage }}');">
      <!-- Dark Overlay -->
      <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/40 to-black/60"></div>
    </div>
    
    <!-- Hero Content -->
    <div class="relative z-10 px-4 sm:px-6 lg:px-8 mt-12 w-full">
      <div class="text-center">
        <!-- Badge -->
        <div class="inline-flex items-center rounded-full px-4 py-1.5 text-sm font-medium bg-white/10 text-white backdrop-blur-sm border border-white/20 mb-8 animate-fade-in-down">
          <span class="relative flex h-2 w-2 mr-2">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2 w-2 bg-orange-400"></span>
          </span>
          Welcome to {!! $siteName !!}
        </div>

        <!-- Main Title -->
        <h1 class="text-5xl sm:text-6xl lg:text-8xl font-extrabold text-white tracking-tight mb-6 drop-shadow-2xl animate-fade-in">
          <span class="block">{{ $heroTitle1 }}</span>
          <span class="block bg-gradient-to-r from-orange-200 via-amber-200 to-yellow-200 bg-clip-text text-transparent pb-2" style="padding-bottom: 2rem;">{{ $heroTitle2 }}</span>
        </h1>

        <!-- Subtitle -->
        <p class="mt-6 text-xl sm:text-2xl lg:text-3xl text-white/90 max-w-4xl mx-auto leading-relaxed drop-shadow-lg animate-fade-in-up">
          {{ $heroSubtitle }}
        </p>

        <!-- CTA Buttons -->
        <div class="mt-12 flex flex-col sm:flex-row gap-4 justify-center items-center animate-fade-in-up animation-delay-300">
          <a href="{{ $heroButton1Url }}" class="inline-flex items-center justify-center px-8 py-4 text-lg font-semibold rounded-full text-white bg-gradient-to-r from-orange-500 to-amber-600 hover:from-orange-600 hover:to-amber-700 transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105">
            {{ $heroButton1Text }}
            <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
            </svg>
          </a>
          <a href="{{ $heroButton2Url }}" class="inline-flex items-center justify-center px-8 py-4 text-lg font-semibold rounded-full text-white bg-white/10 hover:bg-white/20 backdrop-blur-sm border-2 border-white/30 transition-all duration-200">
            {{ $heroButton2Text }}
          </a>
        </div>
      </div>
    </div>

    <!-- Scroll Down Indicator -->
    <a href="#content" id="scroll-indicator" class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-10 animate-bounce transition-opacity duration-500">
      <div class="flex flex-col items-center text-white/90 hover:text-white transition-colors">
        <span class="text-sm mb-2 px-3 py-1">Scroll Down</span>
        <div class="p-2 bg-black/30 rounded-full backdrop-blur-sm">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
          </svg>
        </div>
      </div>
    </a>

    <!-- Wave Divider -->
    <div class="absolute bottom-0 left-0 right-0 z-0 ">
      <svg class="w-full h-auto" viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 120L60 110C120 100 240 80 360 70C480 60 600 60 720 65C840 70 960 80 1080 85C1200 90 1320 90 1380 90L1440 90V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#fffbeb"/>
      </svg>
    </div>
  </div>

  <script>
    // Hide scroll indicator on scroll
    window.addEventListener('scroll', function() {
      const indicator = document.getElementById('scroll-indicator');
      if (indicator) {
        if (window.scrollY > 100) {
          indicator.style.opacity = '0';
          indicator.style.pointerEvents = 'none';
        } else {
          indicator.style.opacity = '1';
          indicator.style.pointerEvents = 'auto';
        }
      }
    });
  </script>
@else
  <!-- Page Header Layout for Other Pages -->
  <div id="header-content" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-8">
    <div class="page-header bg-gradient-to-r from-orange-600 to-amber-600 text-white py-12 rounded-lg shadow-lg mb-8">
      <h1 class="text-4xl font-bold px-4">{!! $title !!}</h1>
    </div>
  </div>
@endif
