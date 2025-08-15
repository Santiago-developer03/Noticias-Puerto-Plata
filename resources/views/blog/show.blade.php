@extends('blog.app')
@section('content')
<main class="mt-10">
    <div class="block md:space-x-2 px-2 lg:p-0">
        <div class="block lg:space-x-2 px-2 lg:p-0 mt-10 mb-10">
            <!-- post cards -->
            <div>
                @foreach ($news as $new)
                    <div class="mt-3 md:mt-5 text-center text-gray-700 font-bold text-4xl mb-5">
                        {{ $new->title }}
                    </div>
                        <div class="flex gap-5 bg-white rounded px-4 leading-normal">
                            <span class="text-justify text-gray-700 text-base mt-5">
                                <img src="{{ asset('storage/' . $new->image) }}" class="float-left mr-4 mb-2 w-full lg:w-1/2 rounded" alt="Imagen de portada">
                                    {!! html_entity_decode($new->body) !!}
                            </span>
                        </div>
                    <div class="flex mt-5">
                        <img src="{{ asset('storage/profiles/' . $new->avatar) }}"
                        class="h-10 w-10 rounded-full mr-2 object-cover" />
                        <div>
                        <p class="font-semibold text-gray-700 text-sm capitalize">{{ $new->author }}</p>
                        <p class="text-gray-600 text-xs"><b>Pubicado el</b> {{ $new->created_at->format('d/m/Y') }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div> 
    <button class="bg-gray-400 hover:bg-gray-300 border-gray-600 border-1 hover:border-gray-800 text-white hover:text-gray-700 px-4 font-bold py-2 rounded-lg">Volver atrás</button>
    {{-- <a href="{{ route('news.index') }}" >Volver atrás</a> --}}
</main>                                   
@endsection