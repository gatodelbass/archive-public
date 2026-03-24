@extends('layouts.app')
@section('content')
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
  var datosEstadoGrafica = <?php echo $graficaCumplimientoMantenimiento; ?>;
  

  google.charts.load("current", {
    packages: ["corechart"]
  });
  google.charts.setOnLoadCallback(drawChart);

  function drawChart() {

    var data1 = google.visualization.arrayToDataTable(datosEstadoGrafica);

    //alert(data1);
    

    var options = {
      colors: ['#ff6b6b', '#0076a3', '75ad0a'],
      left: 10,
        top: 10,
        bottom: 7,
        width: 800,
        height: 350,
          legend: { position: 'bottom' }
        };

    var chart1 = new google.visualization.LineChart(document.getElementById('donutchart1'));
    chart1.draw(data1, options);

    
  }
</script>

<div class="container">
  @if( !is_null(Auth::user()))
  <div class="row justify-content-center">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">{{ __('Informe') }}</div>
        <div class="alert alert-warning" role="alert">Reporte de cumplimiento</div>
        <div class="card-body">
          <a href="{{ route('cumplimiento') }}" class="btn btn-sm btn-primary">Volver</a>
          <br><br>
          <div class="row justify-content-center">
            
              <div class="card">
                <div class="card-header">Mantenimientos programados vs ejecutados</div>
                <div class="card-body">
                  <div id="donutchart1"></div>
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