<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mantenimiento;
use Illuminate\Support\Facades\DB;

class CumplimientoController extends Controller
{
    public function index()
    {
        return view('cumplimiento.index');
    }

    public function generar(Request $request)
    {

        $fechaInicial = \Carbon\Carbon::parse($request->fecha_inicial)->format('Y-m-d');
        $fechaFinal = \Carbon\Carbon::parse($request->fecha_final)->format('Y-m-d');

        $mantenimientos = Mantenimiento::whereBetween('fecha_mantenimiento', [$fechaInicial . " 00:00:00", $fechaFinal . " 23:59:59"])
            ->orderBy('fecha_mantenimiento')->get();


        //GRAFICA ESTADO DEL MANTENIMIENTO
        $datosEstadoMantenimiento = Mantenimiento::select('estado_mantenimiento', DB::raw('count(*) as total'))
            ->whereBetween('fecha_mantenimiento', [$fechaInicial . " 00:00:00", $fechaFinal . " 23:59:59"])
            
            ->groupBy('estado_mantenimiento')
            ->get();

            $graficaEstadoMantenimiento[] = ['Ejecutado', 'No ejecutado'];

            foreach ($datosEstadoMantenimiento as $key => $value) {
                $graficaEstadoMantenimiento[++$key] = [$value->estado_mantenimiento, $value->total];
            }

        //GRAFICA TIPO DEL MANTENIMIENTO
        $datosTipoMantenimiento = Mantenimiento::select('tipo_mantenimiento', DB::raw('count(*) as total'))
            ->whereBetween('fecha_mantenimiento', [$fechaInicial . " 00:00:00", $fechaFinal . " 23:59:59"])
            
            ->groupBy('tipo_mantenimiento')
            ->get();

            $graficaTipoMantenimiento[] = ['Preventivo', 'Correctivo'];

            foreach ($datosTipoMantenimiento as $key => $value) {
                $graficaTipoMantenimiento[++$key] = [$value->tipo_mantenimiento, $value->total];
            }


        

        return view('cumplimiento.reporte')->with('mantenimientos', $mantenimientos)
            ->with('fechaInicial', $fechaInicial)
            ->with('fechaFinal', $fechaFinal)
            
            ->with('graficaEstadoMantenimiento', json_encode($graficaEstadoMantenimiento))
            ->with('graficaTipoMantenimiento', json_encode($graficaTipoMantenimiento));
    }

   
}
