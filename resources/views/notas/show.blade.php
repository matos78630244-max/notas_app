@extends('layouts.app')
@section('titulo', $nota->titulo)

@section('content')

<div class="bg-white rounded-xl shadow p-6 max-w-2xl mx-auto">

    <div class="flex justify-between items-start mb-4">
        <div>
            <div class="flex items-center gap-2 mb-2">
                @if($nota->fijada)
                    <span class="text-yellow-500 text-sm">📌 Fijada</span>
                @endif
                <span class="text-xs bg-gray-100 text-gray-600
                             px-2 py-0.5 rounded-full">
                    {{ $nota->categoria }}
                </span>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">
                {{ $nota->titulo }}
            </h1>
        </div>
    </div>

    <p class="text-gray-700 leading-relaxed mb-6 whitespace-pre-line">
        {{ $nota->contenido }}
    </p>

    <p class="text-xs text-gray-400 mb-6">
        Creada: {{ $nota->created_at->format('d/m/Y H:i') }} —
        Actualizada: {{ $nota->updated_at->format('d/m/Y H:i') }}
    </p>

    <div class="flex gap-3">
        <a href="{{ route('notas.edit', $nota) }}"
           class="bg-yellow-500 text-white px-4 py-2 rounded-lg
                  hover:bg-yellow-600 text-sm font-medium">
            Editar
        </a>

        <form method="POST"
              action="{{ route('notas.destroy', $nota) }}"
              onsubmit="return confirm('¿Eliminar esta nota?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="bg-red-500 text-white px-4 py-2 rounded-lg
                           hover:bg-red-600 text-sm font-medium">
                Eliminar
            </button>
        </form>

        <a href="{{ route('notas.index') }}"
           class="text-gray-600 px-4 py-2 rounded-lg border
                  hover:bg-gray-100 text-sm">
            Volver
        </a>
    </div>

</div>

@endsection