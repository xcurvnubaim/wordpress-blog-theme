@php
  // For Polylang
  if (function_exists('pll_the_languages')) {
    $languages = pll_the_languages(['raw' => 1]);
  }
  // For WPML
  elseif (function_exists('icl_get_languages')) {
    $languages = icl_get_languages('skip_missing=0');
  }
  else {
    $languages = [];
  }
@endphp

@if(!empty($languages))
  <div class="language-switcher relative group">
    <button class="flex items-center gap-2 px-3 py-2 rounded-md {{ is_front_page() ? 'text-white hover:text-orange-300 hover:bg-white/10' : 'text-gray-700 hover:text-orange-600 hover:bg-orange-50' }} transition-colors">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
      </svg>
      <span class="text-sm font-medium uppercase">
        @foreach($languages as $lang)
          @if($lang['current_lang'] ?? $lang['active'] ?? false)
            {{ $lang['slug'] ?? $lang['code'] }}
          @endif
        @endforeach
      </span>
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
      </svg>
    </button>

    <!-- Dropdown -->
    <div class="absolute right-0 mt-2 w-48 rounded-lg shadow-lg {{ is_front_page() ? 'bg-gray-900/95 backdrop-blur-md' : 'bg-white' }} border {{ is_front_page() ? 'border-white/20' : 'border-gray-200' }} opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
      <ul class="py-2">
        @foreach($languages as $lang)
          <li>
            <a href="{{ $lang['url'] }}" 
               class="block px-4 py-2 text-sm {{ is_front_page() ? 'text-white hover:text-orange-300 hover:bg-white/10' : 'text-gray-700 hover:text-orange-600 hover:bg-orange-50' }} transition-colors {{ ($lang['current_lang'] ?? $lang['active'] ?? false) ? 'font-semibold' : '' }}">
              <span class="flex items-center gap-2">
                <span class="uppercase">{{ $lang['slug'] ?? $lang['code'] }}</span>
                <span>{{ $lang['name'] }}</span>
              </span>
            </a>
          </li>
        @endforeach
      </ul>
    </div>
  </div>
@endif
