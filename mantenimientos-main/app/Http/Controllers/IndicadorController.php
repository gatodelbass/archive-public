<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Indicador;

use Carbon;
use Illuminate\Support\Facades\Log;

class IndicadorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $indicadores = Indicador::all()->sortBy('periodo');

        $meses = array("", "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");


        return view('indicadores.index')
            ->with('indicadores', $indicadores)
            ->with('meses', $meses);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {        
        return view('indicadores.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {        
        $indicador = new Indicador;
        $indicador->periodo = $request->get('fecha') . "-01";
        $indicador->anio = "";
        $indicador->mes = "";
        $indicador->mantenimientos_programados = $request->get('programados');        
        $indicador->save();

        return redirect()->route('indicadores.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $indicador = Indicador::find($id);
        return view('indicadores.show')
            ->with('indicador', $indicador);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Indicador  $Indicador
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $indicador = Indicador::find($id);
        return view('indicadores.edit')
            ->with('indicador', $indicador);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $indicador = Indicador::find($id);
       
        $indicador->periodo = $request->get('fecha') . "-01";
        $indicador->anio = "";
        $indicador->mes = "";
        $indicador->mantenimientos_programados = $request->get('programados');        
        $indicador->save();

        return redirect()->route('indicadores.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Log::debug("borrar indicador");
        $indicador = Indicador::find($id);
        $indicador->delete();
        return redirect()->route('indicadores.index');
    }
}
