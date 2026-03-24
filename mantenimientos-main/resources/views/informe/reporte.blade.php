@extends('layouts.app')
@section('content')
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
  var datosPreventivoGrafica = <?php echo $graficaMantenimientoPreventivo; ?>;
  var datosCorrectivoGrafica = <?php echo $graficaMantenimientoCorrectivo; ?>;

  google.charts.load("current", {
    packages: ["corechart"]
  });
  google.charts.setOnLoadCallback(drawChart);

  function drawChart() {

    var data1 = google.visualization.arrayToDataTable(datosPreventivoGrafica);
    var data2 = google.visualization.arrayToDataTable(datosCorrectivoGrafica);

    var options = {

      pieHole: 0.4,
      colors: ['#ff6b6b', '#0076a3'],
      chartArea: {
        left: 10,
        top: 10,
        bottom: 7,
        width: "100%",
        height: "100%",
      }
    };

    var chart1 = new google.visualization.PieChart(document.getElementById('donutchart1'));
    chart1.draw(data1, options);

    var chart2 = new google.visualization.PieChart(document.getElementById('donutchart2'));
    chart2.draw(data2, options);
  }
</script>

<div class="container">
  @if( !is_null(Auth::user()))
  <div class="row justify-content-center">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">Reporte entre fechas {{ $fechaInicial }} y {{ $fechaFinal }}</div>
        <div class="alert alert-warning" role="alert">Total mantenimientos: {{$mantenimientos->count()}}</div>
        <div class="card-body">
          <a href="{{ route('informe') }}" class="btn btn-sm btn-primary">Volver</a>
          <br><br>
          <div class="row">
            <div class="col-md-6">
              <div class="card">
                <div class="card-header">Mantenimientos Preventivos (ejecutados vs no ejecutados)</div>
                <div class="card-body">
                  <div id="donutchart1"></div>
                </div>
                <div class="card-footer text-muted">
                  Preventivos Totales: <b>{{ $preventivosTotales }}</b><br>
                  Preventivos Ejecutados: <b>{{ $preventivosEjecutados }}</b><br>
                  Preventivos No Ejecutados: <b>{{ $preventivosNoEjecutados }}</b>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card">
                <div class="card-header">Mantenimientos Correctivos (ejecutados vs no ejecutados)</div>
                <div class="card-body">
                  <div id="donutchart2"></div>
                </div>
                <div class="card-footer text-muted">
                  Correctivos Totales: <b>{{ $correctivosTotales }}</b><br>
                  Correctivos Ejecutados: <b>{{ $correctivosEjecutados }}</b><br>
                  Correctivos No Ejecutados: <b>{{ $correctivosNoEjecutados }}</b>
                </div>
              </div>
            </div>
          </div>
          <br><br>
          <table class="table table-sm">
            <thead>
              <tr>
                <th>Id</th>
                <th>Fecha</th>
                <th>Código</th>
                <th>Nombre</th>
                <th>Observación</th>
                <th>Estado M.</th>
                <th>Tipo M.</th>
                <th>Tipo Trabajo</th>
                <th>Detalle</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($mantenimientos as $mantenimiento)
              <tr>
                <td>{{ $mantenimiento->id }}</td>
                <td>{{ \Carbon\Carbon::parse($mantenimiento->fecha_mantenimiento)->format('Y/m/d')}}</td>
                <td>{{ $mantenimiento->codigo_equipo }}</td>
                <td>{{ $mantenimiento->nombre_equipo }}</td>
                <td>
                  <p>
                    <a class="btn btn-primary btn-sm" data-toggle="collapse" href="#collapseExample{{ $mantenimiento->id }}" role="button" aria-expanded="false" aria-controls="collapseExample">
                      Ver/Ocultar
                    </a>
                  </p>
                  <div class="collapse" id="collapseExample{{ $mantenimiento->id }}">{{ $mantenimiento->observacion }}</div>
                </td>
                <td>{{ $mantenimiento->estado_mantenimiento }}</td>
                <td>{{ $mantenimiento->tipo_mantenimiento }}</td>
                <td>{{ $mantenimiento->tipo_trabajo }}</td>
                <td>
                  <a href="{{ route('mantenimientos.show', $mantenimiento->id) }}" target="blank" class="btn btn-sm btn-success">
                    Ver
                  </a>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="4">No existen registros de mantenimiento creados.</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  @else
  <div></div>
  @endif
</div>
@endsection