<div id="content" class="wp-content-wrapper">
  @php(the_content())
</div>

@if ($pagination())
  <nav class="page-nav mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" aria-label="Page">
    {!! $pagination !!} 
  </nav>
@endif
