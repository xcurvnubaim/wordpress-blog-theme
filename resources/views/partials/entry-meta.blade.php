<div class="entry-meta flex items-center gap-4 text-sm text-gray-500">
  <time class="dt-published flex items-center gap-2" datetime="{{ get_post_time('c', true) }}">
    <span class="text-gray-400">📅</span>
    {{ get_the_date() }}
  </time>

  <div class="flex items-center gap-2">
    <span class="text-gray-400">👤</span>
    <span>{{ __('By', 'sage') }}</span>
    <a href="{{ get_author_posts_url(get_the_author_meta('ID')) }}" class="p-author h-card text-orange-600 hover:text-orange-700 font-medium">
      {{ get_the_author() }}
    </a>
  </div>
</div>
