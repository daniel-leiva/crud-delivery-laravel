<?php

namespace App\Http\Controllers;

use App\Models\Migrante;
use Illuminate\Http\Request;

/**
 * Class MigranteController
 * @package App\Http\Controllers
 */
class MigranteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $migrantes = Migrante::paginate();

        return view('migrante.index', compact('migrantes'))
            ->with('i', (request()->input('page', 1) - 1) * $migrantes->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $migrante = new Migrante();
        return view('migrante.create', compact('migrante'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Migrante::$rules);

        $migrante = Migrante::create($request->all());

        return redirect()->route('migrantes.index')
            ->with('success', 'Migrante created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $migrante = Migrante::find($id);

        return view('migrante.show', compact('migrante'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $migrante = Migrante::find($id);

        return view('migrante.edit', compact('migrante'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Migrante $migrante
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Migrante $migrante)
    {
        request()->validate(Migrante::$rules);

        $migrante->update($request->all());

        return redirect()->route('migrantes.index')
            ->with('success', 'Migrante updated successfully');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $migrante = Migrante::find($id)->delete();

        return redirect()->route('migrantes.index')
            ->with('success', 'Migrante deleted successfully');
    }
}
