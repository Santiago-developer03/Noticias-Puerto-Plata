@extends('blog.app')
@section('content')
 <main class="mt-10">
      <div class="block md:flex md:space-x-2 px-2 lg:p-0">
        <div class="block md:flex lg:space-x-2 px-2 lg:p-0 mt-10 mb-10">
        <!-- post cards -->
        <div class="w-full lg:w-2/3">
          @foreach ($news as $new)
              <a class="block rounded w-full lg:flex mb-3 md:mb-10 bg-gray-100" href="{{ route('news.show', $new->id) }}" target="_blank">
                <div class="h-48 lg:w-48 flex-none bg-cover text-center overflow-hidden rounded border-1" style="background-image: url({{ asset('storage/' . $new->image) }})" title="Imagen de portada">
                </div>
                <div class="bg-white rounded px-4 flex flex-col justify-between leading-normal border-1">
                  <div>
                    <div class="mt-3 md:mt-0 text-gray-700 font-bold text-2xl mb-2 line-clamp-2">
                        {{ $new->title }}
                    </div>
                    <p class="text-gray-700 text-base mt-5 line-clamp-2">
                      {{ strip_tags(html_entity_decode($new->body)) }}
                    </p>
                  </div>
                  <div class="flex mt-3">
                    <img src="{{ asset('storage/profiles/' . $new->avatar) }}"
                      class="h-10 w-10 rounded-full mr-2 object-cover" />
                    <div>
                      <p class="font-semibold text-gray-700 text-sm capitalize">{{ $new->author }}</p>
                      <p class="text-gray-600 text-xs"><b>Pubicado el</b> {{ $new->created_at->format('d/m/Y') }}</p>
                    </div>
                  </div>
                </div>
              </a>
            @endforeach

              <div class="flex items-center md:items-start justify-center md:justify-start mb-5 md:mb-0 mt-6">
                {{ $news->links('vendor.pagination.custom-tailwind') }}
              </div>
              
          </div> 

        <!-- right sidebar -->
        <div class="w-full lg:w-1/2 px-3">
          <!-- topics -->
          <div class="mb-4">
            <h5 class="font-bold text-lg uppercase text-gray-700 px-1 mb-2"> Categorías </h5>
            <ul>
              <li class="px-1 py-4 border-b border-t border-white hover:border-gray-200 transition duration-300">
                <a href="#" class="flex items-center text-gray-600 cursor-pointer">
                  <span class="inline-block h-4 w-4 bg-green-300 mr-3"></span>
                  Nacional
                  <span class="text-gray-500 ml-auto">23 articles</span>
                  <i class='text-gray-500 bx bx-right-arrow-alt ml-1'></i>
                </a>
              </li>
              <li class="px-1 py-4 border-b border-t border-white hover:border-gray-200 transition duration-300">
                <a href="#" class="flex items-center text-gray-600 cursor-pointer">
                  <span class="inline-block h-4 w-4 bg-indigo-300 mr-3"></span>
                  Internacional
                  <span class="text-gray-500 ml-auto">18 articles</span>
                  <i class='text-gray-500 bx bx-right-arrow-alt ml-1'></i>
                </a>
              </li>
              <li class="px-1 py-4 border-b border-t border-white hover:border-gray-200 transition duration-300">
                <a href="#" class="flex items-center text-gray-600 cursor-pointer">
                  <span class="inline-block h-4 w-4 bg-yellow-300 mr-3"></span>
                  Tecnología
                  <span class="text-gray-500 ml-auto">34 articles</span>
                  <i class='text-gray-500 bx bx-right-arrow-alt ml-1'></i>
                </a>
              </li>
              <li class="px-1 py-4 border-b border-t border-white hover:border-gray-200 transition duration-300">
                <a href="#" class="flex items-center text-gray-600 cursor-pointer">
                  <span class="inline-block h-4 w-4 bg-blue-300 mr-3"></span>
                  Entretenimiento
                  <span class="text-gray-500 ml-auto">9 articles</span>
                  <i class='text-gray-500 bx bx-right-arrow-alt ml-1'></i>
                </a>
              </li>
            </ul>
          </div>

          <!-- divider -->
          <div class="border border-dotted"></div>

          <!-- subscribe -->
          <div class="p-1 mt-4 mb-4">
            <h5 class="font-bold text-lg uppercase text-gray-700 mb-2"> Suscríbete </h5>
            <p class="text-gray-600">
              Suscríbete a nuestro boletín. Te enviamos los mejores artículos a su correo electrónico.
            </p>
            <input placeholder="Ingrese su correo electrónico"
              class="text-gray-700 bg-gray-100 rounded-t hover:outline-none p-2 w-full mt-4 border" />
            <button class="px-4 py-2 bg-indigo-600 text-gray-200 rounded-b w-full capitalize tracking-wide">
              Subscribir
            </button>
          </div>
          

          <!-- divider -->
          {{-- <div class="border border-dotted"></div> --}}
            
        </div>

      </div>
    </main>
                                            
@endsection