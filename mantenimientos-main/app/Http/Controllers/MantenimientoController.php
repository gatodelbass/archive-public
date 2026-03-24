<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mantenimiento;

use Carbon;
use Illuminate\Support\Facades\Log;

class MantenimientoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {      
        $fechaInicial = null;
        $fechaFinal = null;

        //$mantenimientos = Mantenimiento::query();


        $query = Mantenimiento::query();
        

        $query->when(!empty($request->fecha_inicial) && !empty($request->fecha_final), function ($q) {
            
            $fechaInicial = \Carbon\Carbon::parse(request('fecha_inicial'))->format('Y-m-d');
            $fechaFinal = \Carbon\Carbon::parse(request('fecha_final'))->format('Y-m-d');

            Log::debug("con fecha inicial " . $fechaInicial);
            Log::debug("con fecha final " . $fechaFinal);

            

            return $q->whereBetween('fecha_mantenimiento', [$fechaInicial . " 00:00:00", $fechaFinal . " 23:59:59"]);
        });


        

if(!empty($request->texto)){
    $query->when($request->campo == 'codigo_equipo', function ($q) {
        return $q->where('codigo_equipo', 'like', '%' . request('texto') . '%');
    });
    
    $query->when($request->campo == 'nombre_equipo', function ($q) {
        return $q->where('nombre_equipo', 'like', '%' . request('texto') . '%');
    });
} 



$mantenimientos = $query->get();


        return view('mantenimientos.index')
            ->with('mantenimientos', $mantenimientos)
            ->with('fechaInicial', $fechaInicial)
            ->with('fechaFinal', $fechaFinal);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        Log::debug("entra card create");
        return view('mantenimientos.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $mantenimiento = new Mantenimiento;
        $mantenimiento->fecha_mantenimiento = $request->get('fecha');
        $mantenimiento->codigo_equipo = $request->get('codigo');
        $mantenimiento->nombre_equipo = $request->get('nombre');
        $mantenimiento->observacion = $request->get('observaciones');
        $mantenimiento->estado_mantenimiento = $request->get('estado_mantenimiento');
        $mantenimiento->tipo_mantenimiento = $request->get('tipo_mantenimiento');
        $mantenimiento->tipo_trabajo = $request->get('tipo_trabajo');
        $mantenimiento->save();

        return redirect()->route('mantenimientos.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $mantenimiento = Mantenimiento::find($id);
        return view('mantenimientos.show')
            ->with('mantenimiento', $mantenimiento);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Mantenimiento  $Mantenimiento
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $mantenimiento = Mantenimiento::find($id);
        return view('mantenimientos.edit')
            ->with('mantenimiento', $mantenimiento);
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
        $mantenimiento = Mantenimiento::find($id);

        $mantenimiento->fecha_mantenimiento = $request->get('fecha');
        $mantenimiento->codigo_equipo = $request->get('codigo');
        $mantenimiento->nombre_equipo = $request->get('nombre');
        $mantenimiento->observacion = $request->get('observaciones');
        $mantenimiento->estado_mantenimiento = $request->get('estado_mantenimiento');
        $mantenimiento->tipo_mantenimiento = $request->get('tipo_mantenimiento');
        $mantenimiento->tipo_trabajo = $request->get('tipo_trabajo');
        $mantenimiento->save();

        return redirect()->route('mantenimientos.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Mantenimiento $mantenimiento)
    {
        $mantenimiento->delete();
        return redirect()->route('mantenimientos.index');
    }
}
