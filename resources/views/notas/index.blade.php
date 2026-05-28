@extends('layouts.app')
@section('titulo', 'Mis Notas')

@section('content')

<h1 class="text-2xl font-bold text-gray-800 mb-6">Mis Notas</h1>

@if($notas->isEmpty())
    <div class="bg-white rounded-xl shadow p-8 text-center text-gray-500">
        No hay notas aún.
        <a href="{{ route('notas.create') }}" class="text-green-600 underline">
            Crea una
        </a>
    </div>
@else
    <div class="grid gap-4">
        @foreach($notas as $nota)
            <div class="bg-white rounded-xl shadow p-5 flex justify-between items-start">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        @if($nota->fijada)
                            <span class="text-yellow-500 text-sm">📌 Fijada</span>
                        @endif
                        <span class="text-xs bg-gray-100 text-gray-600
                                     px-2 py-0.5 rounded-full">
                            {{ $nota->categoria }}
                        </span>
                    </div>
                    <h2 class="text-lg font-semibold text-gray-800">
                        {{ $nota->titulo }}
                    </h2>
                    <p class="text-gray-500 text-sm mt-1 line-clamp-2">
                        {{ $nota->contenido }}
                    </p>
                </div>

                <div class="flex gap-2 ml-4 shrink-0">
                    <a href="{{ route('notas.show', $nota) }}"
                       class="text-sm text-blue-600 hover:underline">Ver</a>
                    <a href="{{ route('notas.edit', $nota) }}"
                       class="text-sm text-yellow-600 hover:underline">Editar</a>
                    <form method="POST"
                          action="{{ route('notas.destroy', $nota) }}"
                          onsubmit="return confirm('¿Eliminar esta nota?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="text-sm text-red-600 hover:underline">
                            Eliminar
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif

@endsection