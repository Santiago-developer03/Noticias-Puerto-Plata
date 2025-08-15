@extends('layouts.app')

@section('content')

<div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8">
  <div class="sm:mx-auto sm:w-full sm:max-w-sm">
    <img class="mx-auto h-45 w-auto" src="{{ asset("image/Noticias Puerto Plata (Logo).png") }}" alt="Noticias Puerto Plata" />
    <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-gray-900">Regístrate a Noticias Puerto Plata</h2>
  </div>

  <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
    <form class="space-y-6" method="POST" action="{{ route('register') }}">
        @csrf
      <div>
        <label for="name" class="@error('name') is-invalid @enderror block text-sm/6 font-medium text-gray-900">Nombre completo</label>
        <div class="mt-2">
          <input type="name" name="name" id="name" autocomplete="off" value="{{ old('name') }}" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
        </div>
        @error('name')
            <span class="invalid-feedback text-red-400 text-sm" role="alert">
                <b>{{ $message }}</b>
            </span>
        @enderror
      </div>
      <div>
        <label for="email" class="block text-sm/6 font-medium text-gray-900">Correo Electrónico</label>
        <div class="mt-2">
          <input type="email" name="email" id="email" autocomplete="off" value="{{ old('email') }}" class="@error('email') is-invalid @enderror block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
        </div>
        @error('email')
            <span class="invalid-feedback text-red-400 text-sm" role="alert">
                <b>{{ $message }}</b>
            </span>
        @enderror
      </div>

      <div>
        <div class="flex items-center justify-between">
          <label for="password" class="block text-sm/6 font-medium text-gray-900">Contraseña</label>
        </div>
        <div class="mt-2">
          <input type="password" name="password" id="password" autocomplete="new-password" class="@error('password') is-invalid @enderror block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
        </div>
            @error('password')
                <span class="invalid-feedback text-red-400 text-sm" role="alert">
                    <b>{{ $message }}</b>
                </span>
            @enderror
      </div>

      <div>
          <div class="flex items-center justify-between">
            <label for="password-confirm" class="block text-sm/6 font-medium text-gray-900">Confirmar contraseña</label>
          </div>
          <div class="mt-2">
            <input type="password" name="password_confirmation" id="password-confirm" autocomplete="new-password" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
          </div>
      </div>

      <div class="flex gap-2">
        <a href="{{ route('login') }}" class="flex w-full justify-center rounded-md bg-gray-500 px-3 py-1.5 text-sm/6 font-semibold text-white shadow-xs hover:bg-gray-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Iniciar Sesión</a>
        <button type="submit" class="flex w-full justify-center rounded-md bg-indigo-600 px-3 py-1.5 text-sm/6 font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Registrar</button>
      </div>
    </form>
  </div>
</div>
@endsection
