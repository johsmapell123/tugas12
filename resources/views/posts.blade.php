<x-layout>
  <x-slot:title>{{ $title }}</x-slot:title>
  <h3>blog pageeee</h3>


  @foreach ($posts as $post)
    <article class="py-8 max-w-screen-md border-b border-gray-300">
      {{-- @dd($post->categories) --}}
      <a href="/posts/{{ $post->slug }}" class="hover:underline">
        <h2 class="mb-1 text-3xl tracking-tight font-bold text-gray-900">{{ $post->title }}</h2>
      </a>

      <div>
        <a href="/authors/{{ $post->author->username }}"
          class=" text-base text-gray-500 hover:underline">{{ $post->author->name }}</a> |
        @foreach ($post->categories as $cat)
          <a href="/categories/" class=" text-base text-gray-500 hover:underline">{{ $cat->name }}</a>
        @endforeach
        | <p>{{ $post->created_at->format('j F Y') }}</p>
      </div>

      <p class="my-4 font-light">{{ Str::limit($post['body'], 100) }}</p>
      <div class="flex items-center">
        <div class="flex items-center space-x-4">
          <p class="text-gray-500 dark:text-gray-400 text-xs">Tags:</p>
          @foreach ($post->categories as $category)
            <a href="/categories/{{ $category->slug }}"
              class="bg-gray-300 text-gray-800 dark:bg-gray-700 dark:text-gray-200 text-xs py-1 px-3 rounded-full hover:bg-gray-800 hover:text-white dark:hover:bg-gray-600 dark:hover:text-white">
              {{ $category->name }}
            </a>
          @endforeach
        </div>
        
      </div>
      <a href="/posts/{{ $post->slug }}" class="font-medium text-blue-500 hover:underline">Read more &raquo;</a>
  @endforeach

  </article>
</x-layout>
