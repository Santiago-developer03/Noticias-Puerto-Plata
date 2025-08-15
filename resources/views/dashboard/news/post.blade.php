@extends('dashboard.app')
@section('content')
<div class="flex item-end justify-end">
    <a href="{{ route('post.create') }}">
        <button class="bg-green-400 hover:bg-green-500 py-2 px-3 rounded mb-3 text-white font-bold"><span class="text-xl">+ </span>Subir Noticia</button>
    </a>
</div>
@if (session('success'))
    <div x-data="{ open: ! false }">
        <div id="alert-2" x-show="open" x-transition class="flex items-center p-4 mb-4 text-green-700 rounded-lg bg-green-100 dark:bg-green-200 dark:text-green-800" role="alert">
            <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
            </svg>
            <div class="ms-3 text-lg font-medium">
                {{ session('success') }}
            </div>
            <button x-on:click="open = ! open" type="button" class="ms-auto -mx-1.5 -my-1.5 text-green-700 dark:text-green-800 dark:hover:text-green-600 p-1.5 inline-flex items-center justify-center h-8 w-8" data-dismiss-target="#alert-2" aria-label="Close">
                <svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                </svg>
            </button>
        </div>
    </div>
@elseif (session('danger'))
    <div x-data="{ open: ! false }">
        <div id="alert-2" x-show="open" x-transition class="flex items-center p-4 mb-4 text-red-700 rounded-lg bg-red-100 dark:bg-red-200 dark:text-red-800" role="alert">
            <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
            </svg>
            <div class="ms-3 text-lg font-medium">
                {{ session('danger') }}
            </div>
            <button x-on:click="open = ! open" type="button" class="ms-auto -mx-1.5 -my-1.5 text-red-700 dark:text-red-800 dark:hover:text-red-600 p-1.5 inline-flex items-center justify-center h-8 w-8" data-dismiss-target="#alert-2" aria-label="Close">
                <svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                </svg>
            </button>
        </div>
    </div>
@endif

@foreach ($posts as $post)
    <div class="block lg:flex mb-5">
        <a class="rounded" href="{{ route('post.show', $post->id) }}" target="_blank">
            <div class="w-64 h-48 mx-auto">
                <img src="{{ asset('storage/' . $post->image) }}" class="object-cover w-full h-full rounded">
            </div>
            <div class="bg-white rounded px-4 flex leading-normal">
                <div>
                    <div class="mb-3">
                        <span class=" text-gray-700 font-bold text-xl md:text-2xl">
                            {{ $post->title }}
                        </span>
                        <p class="font-semibold text-gray-700 text-sm capitalize">{{ $post->category }}</p>
                    </div>
                    <span class="text-gray-700 text-base line-clamp-2">
                        {{ strip_tags(html_entity_decode($post->body)) }}
                    </span>

                    <div class="flex mt-5 gap-3">
                        <div class="flex">
                            <img src="{{ asset('storage/profiles/' . $post->avatar) }}" class="h-10 w-10 rounded-full mr-2 object-cover" />
                            <div>
                                <p class="font-semibold text-gray-700 text-sm capitalize">{{ $post->author }}</p>
                                <p class="text-gray-600 text-xs">{{ $post->created_at->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <a href="{{ route('post.edit', $post->id) }}">
                                <button class="bg-yellow-400 hover:bg-yellow-500 p-2 rounded border-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" height="19" width="20.5" viewBox="0 0 576 512">
                                        <path fill="#ffffff" d="M402.6 83.2l90.2 90.2c3.8 3.8 3.8 10 0 13.8L274.4 405.6l-92.8 10.3c-12.4 1.4-22.9-9.1-21.5-21.5l10.3-92.8L388.8 83.2c3.8-3.8 10-3.8 13.8 0zm162-22.9l-48.8-48.8c-15.2-15.2-39.9-15.2-55.2 0l-35.4 35.4c-3.8 3.8-3.8 10 0 13.8l90.2 90.2c3.8 3.8 10 3.8 13.8 0l35.4-35.4c15.2-15.3 15.2-40 0-55.2zM384 346.2V448H64V128h229.8c3.2 0 6.2-1.3 8.5-3.5l40-40c7.6-7.6 2.2-20.5-8.5-20.5H48C21.5 64 0 85.5 0 112v352c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48V306.2c0-10.7-12.9-16-20.5-8.5l-40 40c-2.2 2.3-3.5 5.3-3.5 8.5z"/>
                                    </svg>
                                </button>
                            </a>
                            <form action="{{ route('post.destroy', $post->id) }}" method="POST" enctype="multipart/form-data">
                                @method('DELETE') @csrf
                                <button type="submit" class="bg-red-400 hover:bg-red-500 p-2 rounded border-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" height="19" width="20.5" viewBox="0 0 448 512">
                                        <path fill="#ffffff" d="M135.2 17.7L128 32 32 32C14.3 32 0 46.3 0 64S14.3 96 32 96l384 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-96 0-7.2-14.3C307.4 6.8 296.3 0 284.2 0L163.8 0c-12.1 0-23.2 6.8-28.6 17.7zM416 128L32 128 53.2 467c1.6 25.3 22.6 45 47.9 45l245.8 0c25.3 0 46.3-19.7 47.9-45L416 128z"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </a>        
    </div>
@endforeach
<div class="flex md:flex-none items-center md:items-start justify-center md:justify-start mt-6">
    {{ $posts->links('vendor.pagination.custom-tailwind') }}
</div>
@endsection