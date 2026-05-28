<?php

namespace App\Http\Controllers;

use App\Http\Requests\NotaRequest;
use App\Models\Nota;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotaController extends Controller
{
    public function index(): View
    {
        $notas = Nota::orderByDesc('fijada')
                     ->orderByDesc('created_at')
                     ->get();
        return view('notas.index', compact('notas'));
    }

    public function create(): View
    {
        return view('notas.create');
    }

    public function store(NotaRequest $request): RedirectResponse
    {
        Nota::create($request->validated() +
                     ['fijada' => $request->boolean('fijada')]);
        return redirect()->route('notas.index')
                         ->with('exito', 'Nota creada con éxito.');
    }

    public function show(Nota $nota): View
    {
        return view('notas.show', compact('nota'));
    }

    public function edit(Nota $nota): View
    {
        return view('notas.edit', compact('nota'));
    }

    public function update(NotaRequest $request, Nota $nota): RedirectResponse
    {
        $nota->update($request->validated() +
                      ['fijada' => $request->boolean('fijada')]);
        return redirect()->route('notas.index')
                         ->with('exito', 'Nota actualizada.');
    }

    public function destroy(Nota $nota): RedirectResponse
    {
        $nota->delete();
        return redirect()->route('notas.index')
                         ->with('exito', 'Nota eliminada.');
    }
}