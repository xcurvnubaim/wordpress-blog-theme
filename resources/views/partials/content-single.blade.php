<article @php(post_class('h-entry'))>
  {{-- <header>
    <h1 class="p-name">
      {!! $title !!}
    </h1>

    @include('partials.entry-meta')
  </header> --}}

  <div class="wp-content-wrapper e-content w-full">
    @php(the_content())
  </div>

  @if ($pagination())
    <footer class="w-full">
      <nav class="page-nav" aria-label="Page">
        {!! $pagination !!}
      </nav>
    </footer>
  @endif

  {{-- @php(comments_template()) --}}
</article>
