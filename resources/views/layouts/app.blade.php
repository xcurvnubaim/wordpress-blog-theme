<!doctype html>
<html @php(language_attributes())>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php(do_action('get_header'))
    @php(wp_head())

    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>

  <body @php(body_class())>
    @php(wp_body_open())

    <div id="app" class="flex flex-col min-h-screen bg-linear-to-b from-orange-50 via-amber-50 to-yellow-50">
      <a class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-orange-600 focus:text-white focus:rounded" href="#main">
        {{ __('Skip to content', 'sage') }}
      </a>

      @include('sections.header')

      @hasSection('hero')
        @yield('hero')
      @endif

      <main id="main" class="main flex-1 w-full">
        @if(is_front_page())
          <div id="content" class="mx-auto py-16">
            @yield('content')
          </div>
        @else
          <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
            @yield('content')
          </div>
        @endif
      </main>

      @hasSection('sidebar')
        <aside class="sidebar w-full bg-amber-50 border-t border-orange-200">
          <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-8">
            @yield('sidebar')
          </div>
        </aside>
      @endif

      @include('sections.footer')
    </div>

    @php(do_action('get_footer'))
    @php(wp_footer())
  </body>
</html>
