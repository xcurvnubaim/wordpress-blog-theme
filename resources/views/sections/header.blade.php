<header class="banner {{ is_front_page() ? 'absolute top-0 left-0 right-0 bg-transparent border-b-0 shadow-none' : 'sticky bg-amber-50 shadow-md border-b border-orange-200' }} top-0 z-50 transition-all duration-300 w-full">
  <div class="w-full px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
    <a class="flex gap-4 brand text-2xl font-bold no-underline {{ is_front_page() ? 'text-white hover:text-orange-300' : 'bg-gradient-to-r from-orange-600 to-amber-600 bg-clip-text text-transparent' }} hover:opacity-80 transition-all" href="{{ home_url('/') }}">
      {!! $siteIcon !!} {!! $siteName !!}
    </a>

    @if (has_nav_menu('primary_navigation'))
      <!-- Desktop navigation and language switcher -->
      <div class="hidden lg:flex items-center gap-4">
        <nav class="nav-primary" aria-label="{{ wp_get_nav_menu_name('primary_navigation') }}">
          {!! wp_nav_menu(['theme_location' => 'primary_navigation', 'menu_class' => 'nav flex gap-8 ' . (is_front_page() ? 'text-white' : ''), 'echo' => false]) !!}
        </nav>
        @include('components.language-switcher')
      </div>

      <!-- Hamburger button for mobile -->
      <button id="mobile-menu-toggle" class="lg:hidden inline-flex items-center justify-center p-2 rounded-md {{ is_front_page() ? 'text-white hover:text-orange-300 hover:bg-white/10' : 'text-gray-700 hover:text-orange-600 hover:bg-orange-100' }} focus:outline-none focus:ring-2 focus:ring-inset focus:ring-orange-600" aria-expanded="false">
        <span class="sr-only">Open main menu</span>
        <!-- Icon when menu is closed -->
        <svg id="menu-icon-open" class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
        <!-- Icon when menu is open -->
        <svg id="menu-icon-close" class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>

      <!-- Mobile navigation -->
      <nav id="mobile-menu" class="nav-primary-mobile hidden absolute top-full left-0 right-0 {{ is_front_page() ? 'bg-gray-900/95 backdrop-blur-md' : 'bg-amber-50' }} shadow-lg" aria-label="{{ wp_get_nav_menu_name('primary_navigation') }}">
        {!! wp_nav_menu(['theme_location' => 'primary_navigation', 'menu_class' => 'nav flex flex-col gap-2 px-4 py-4', 'echo' => false]) !!}
        <div class="px-4 py-2 border-t {{ is_front_page() ? 'border-white/20' : 'border-orange-200' }} mt-2">
          @include('components.language-switcher')
        </div>
      </nav>
    @endif
  </div>
</header>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('mobile-menu-toggle');
    const menu = document.getElementById('mobile-menu');
    const menuIconOpen = document.getElementById('menu-icon-open');
    const menuIconClose = document.getElementById('menu-icon-close');

    if (toggle && menu) {
      toggle.addEventListener('click', function() {
        const isHidden = menu.classList.contains('hidden');
        
        if (isHidden) {
          menu.classList.remove('hidden');
          menuIconOpen.classList.add('hidden');
          menuIconClose.classList.remove('hidden');
          toggle.setAttribute('aria-expanded', 'true');
        } else {
          menu.classList.add('hidden');
          menuIconOpen.classList.remove('hidden');
          menuIconClose.classList.add('hidden');
          toggle.setAttribute('aria-expanded', 'false');
        }
      });

      // Close menu when a link is clicked
      const menuLinks = menu.querySelectorAll('a');
      menuLinks.forEach(link => {
        link.addEventListener('click', function() {
          menu.classList.add('hidden');
          menuIconOpen.classList.remove('hidden');
          menuIconClose.classList.add('hidden');
          toggle.setAttribute('aria-expanded', 'false');
        });
      });
    }
  });
</script>
