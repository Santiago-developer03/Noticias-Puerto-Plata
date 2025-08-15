@extends('dashboard.app')
@section('content')
<main class="mt-10">
    <div class="block md:space-x-2 px-2 lg:p-0">
        <div class="block lg:space-x-2 px-2 lg:p-0">
            <!-- post cards -->
            <div>
                @foreach ($posts as $post)
                    <div class="mt-3 md:mt-5 text-center text-gray-700 font-bold text-4xl mb-5">
                        {{ $post->title }}
                    </div>
                        <div class="flex gap-5 bg-white rounded px-4 leading-normal">
                            <span class="text-justify text-gray-700 text-base mt-5">
                                <img src="{{ asset('storage/' . $post->image) }}" class="float-left mr-4 mb-2 w-full lg:w-1/5 rounded" alt="Imagen de portada">
                                    {!! html_entity_decode($post->body) !!}
                            </span>
                        </div>
                    <div class="flex mt-5">
                        <img src="{{ asset('storage/profiles/' . $post->avatar) }}"
                        class="h-10 w-10 rounded-full mr-2 object-cover" />
                        <div>
                        <p class="font-semibold text-gray-700 text-sm capitalize">{{ $post->author }}</p>
                        <p class="text-gray-600 text-xs"><b>Pubicado el</b> {{ $post->created_at->format('d/m/Y') }}</p>
                    </div>
                </div>
                @endforeach
        </div>
    </div> 
    {{-- <a href="{{ route('news.index') }}" class="border-gray-600 border-1 hover:border-none text-black hover:text-white px-4 py-2 rounded-lg hover:bg-gray-400">Volver atrás</a> --}}
</main>                                       
@endsection