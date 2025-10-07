<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <h3>blog pageeee</h3>


   
        
    
    <article class="py-8 max-w-screen-md ">

         

       
      
 
        <div class="text-base text-gray-500">
            <a href="/authors/{{ $post->author->id}}" class="hover:underline">{{ $post->author->name}}</a> | {{ $post->created_at->format('j F Y') }}
        </div>

        <p class="mb-4 text-gray-700 leading-relaxed">{{ $post['body'] }}</p>
        <a href="/posts" class="font-medium text-blue-500 hover:underline">&raquo;Back to posts </a>

  

    </article>
</x-layout>