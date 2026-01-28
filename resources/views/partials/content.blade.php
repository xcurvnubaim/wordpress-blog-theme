<article @php(post_class('group bg-amber-50 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-orange-100 hover:border-orange-300 hover:-translate-y-1 mb-8'))>
  @if (has_post_thumbnail())
    <div class="overflow-hidden">
      <a href="{{ get_permalink() }}">
        <img src="{{ get_the_post_thumbnail_url(null, 'large') }}" alt="{!! $title !!}" class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500">
      </a>
    </div>
  @endif
  
  <div class="p-6">
    <header>
      <h2 class="entry-title">
        <a href="{{ get_permalink() }}" class="text-2xl font-bold text-gray-900 hover:text-orange-600 transition-colors group-hover:text-orange-600">
          {!! $title !!}
        </a>
      </h2>

      <div class="mt-3">
        @include('partials.entry-meta')
      </div>
    </header>

    <div class="entry-summary mt-4 text-gray-600 leading-relaxed line-clamp-3">
      @php(the_excerpt())
    </div>
    
    <div class="mt-6">
      <a href="{{ get_permalink() }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-orange-500 to-amber-600 text-white rounded-full hover:from-orange-600 hover:to-amber-700 transition-all duration-200 font-semibold shadow-md hover:shadow-lg group-hover:scale-105">
        {{ __('Read More', 'sage') }}
        <svg class="ml-2 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
      </a>
    </div>
  </div>
</article>
