<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mantenimiento;
use App\Models\Indicador;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InformeController extends Controller
{
    public function index()
    {
        return view('informe.index');
    }

    public function generar(Request $request)
    {

        $fechaInicial = \Carbon\Carbon::parse($request->fecha_inicial)->format('Y-m-d');
        $fechaFinal = \Carbon\Carbon::parse($request->fecha_final)->format('Y-m-d');

        $mantenimientos = Mantenimiento::whereBetween('fecha_mantenimiento', [$fechaInicial . " 00:00:00", $fechaFinal . " 23:59:59"])
            ->orderBy('fecha_mantenimiento')->get();

        $preventivosTotales = 0;
        $preventivosEjecutados = 0;
        $preventivosNoEjecutados = 0;

        $correctivosTotales = 0;
        $correctivosEjecutados = 0;
        $correctivosNoEjecutados = 0;

        foreach ($mantenimientos as $mantenimiento) {
            if ($mantenimiento->tipo_mantenimiento == 'Preventivo') {
                $preventivosTotales++;
                if ($mantenimiento->estado_mantenimiento == 'Ejecutado') {
                    $preventivosEjecutados++;
                } else {
                    $preventivosNoEjecutados++;
                }
            } else {
                $correctivosTotales++;
                if ($mantenimiento->estado_mantenimiento == 'Ejecutado') {
                    $correctivosEjecutados++;
                } else {
                    $correctivosNoEjecutados++;
                }
            }
        }

        //GRAFICA ESTADO DEL MANTENIMIENTO
        $datosMantenimientoPreventivo = Mantenimiento::select('estado_mantenimiento', DB::raw('count(*) as total'))
            ->whereBetween('fecha_mantenimiento', [$fechaInicial . " 00:00:00", $fechaFinal . " 23:59:59"])
            ->where('tipo_mantenimiento', '=', 'Preventivo')
            ->groupBy('estado_mantenimiento')
            ->get();

        $graficaMantenimientoPreventivo[] = ['Ejecutado', 'No ejecutado'];

        foreach ($datosMantenimientoPreventivo as $key => $value) {
            $graficaMantenimientoPreventivo[++$key] = [$value->estado_mantenimiento, $value->total];
        }

        //GRAFICA TIPO DEL MANTENIMIENTO
        $datosMantenimientoCorrectivo = Mantenimiento::select('estado_mantenimiento', DB::raw('count(*) as total'))
            ->whereBetween('fecha_mantenimiento', [$fechaInicial . " 00:00:00", $fechaFinal . " 23:59:59"])
            ->where('tipo_mantenimiento', '=', 'Correctivo')
            ->groupBy('estado_mantenimiento')
            ->get();

        $graficaMantenimientoCorrectivo[] = ['Ejecutado', 'No ejecutado'];


        foreach ($datosMantenimientoCorrectivo as $key => $value) {
            $graficaMantenimientoCorrectivo[++$key] = [$value->estado_mantenimiento, $value->total];
        }

        return view('informe.reporte')
            ->with('mantenimientos', $mantenimientos)
            ->with('fechaInicial', $fechaInicial)
            ->with('fechaFinal', $fechaFinal)
            ->with('graficaMantenimientoPreventivo', json_encode($graficaMantenimientoPreventivo))
            ->with('graficaMantenimientoCorrectivo', json_encode($graficaMantenimientoCorrectivo))
            ->with('preventivosTotales', $preventivosTotales)
            ->with('preventivosEjecutados', $preventivosEjecutados)
            ->with('preventivosNoEjecutados', $preventivosNoEjecutados)
            ->with('correctivosTotales', $correctivosTotales)
            ->with('correctivosEjecutados', $correctivosEjecutados)
            ->with('correctivosNoEjecutados', $correctivosNoEjecutados);
    }

    public function cumplimiento()
    {
        return view('cumplimiento.index');
    }

    /* 
    ** GENERA GRÁFICA TIPO LINEA QUE REPRESENTA LOS MANTENIMIENTOS PROGRAMADOS RESPECTO DE LOS EJECUTADOS 
    */
    public function generarCumplimiento(Request $request)
    {
        $mantenimientosTabla = Mantenimiento::select()
            ->whereYear('fecha_mantenimiento', $request->get('anio'))
            ->where('estado_mantenimiento', "Ejecutado")
            ->get();

        $mantenimientos = Mantenimiento::whereYear('fecha_mantenimiento', $request->get('anio'))
            ->where('estado_mantenimiento', "Ejecutado")
            ->get()->groupBy(function ($d) {
                return \Carbon\Carbon::parse($d->fecha_mantenimiento)->format('m');
            })->toArray();


        $indicadores = Indicador::select('mantenimientos_programados', DB::raw('MONTH(periodo) as mes'))
            ->whereYear('periodo', $request->get('anio'))
            ->get();

        $j = 1;

        $arrayProgramados = array();
        foreach ($indicadores as $key => $value) {
            $arrayProgramados[$value->mes] = $value->mantenimientos_programados;
            $j++;
        }

        $arrayEjecutados = array();
        foreach ($mantenimientos as $key => $value) {
            $arrayEjecutados[ltrim($key, '0')] = count($value);
        }

        $arrayMeta = array();
        foreach ($arrayProgramados as $key => $value) {

            $meta = round($arrayProgramados[$key] * 90 / 100);
            $arrayMeta[ltrim($key, '0')] = $meta;
        }

        $i = 1;
        $graficaCumplimientoMantenimiento[0] = ['Mes', 'Programado', 'Ejecutado', 'Meta'];

        $meses = array("Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic");
        //$meses = array("", "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");

        foreach ($meses as $key => $value) {

            $programados = 0;
            $ejecutados = 0;
            $meta = 0;

            if (!empty($arrayProgramados[$i])) {
                $programados = $arrayProgramados[$i];
            }

            if (!empty($arrayEjecutados[$i])) {
                $ejecutados = $arrayEjecutados[$i];
            }

            if (!empty($arrayMeta[$i])) {
                $meta = $arrayMeta[$i];
            }

            $graficaCumplimientoMantenimiento[$i] = [$meses[$key], $programados, $ejecutados, $meta];
            $i++;
        }

        return view('cumplimiento.reporte')->with('graficaCumplimientoMantenimiento', json_encode($graficaCumplimientoMantenimiento))
            ->with('mantenimientos', $mantenimientosTabla);
    }
}
