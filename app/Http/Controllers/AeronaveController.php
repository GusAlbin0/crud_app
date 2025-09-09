<?php

namespace App\Http\Controllers;

use App\Models\Aeronave;
use App\Http\Requests\StoreAeronaveRequest;
use App\Http\Requests\UpdateAeronaveRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AeronaveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() : View
    {
        return view('aeronaves.index', [
            'aeronaves' => Aeronave::latest()->paginate(3)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() : View
    {
        return view('aeronaves.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAeronaveRequest $request) : RedirectResponse
    {
        Aeronave::create($request->validated());

        return redirect()->route('aeronaves.index')
                ->withSuccess('Nova Aeronave adicionada com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Aeronave $aeronave) : View
    {
        return view('aeronaves.show', compact('aeronave'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Aeronave $aeronave) : View
    {
        return view('aeronaves.edit', compact('aeronave'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAeronaveRequest $request, Aeronave $aeronave) : RedirectResponse
    {
        $aeronave->update($request->validated());

        return redirect()->back()
                ->withSuccess('Aeronave Atualizada com Sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Aeronave $aeronave) : RedirectResponse
    {
        $aeronave->delete();

        return redirect()->route('aeronaves.index')
                ->withSuccess('Aeronave Deletada com Sucesso.');
    }
}