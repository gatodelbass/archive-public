@extends('layouts.app')
@section('content')
<div class="container">
  @if( !is_null(Auth::user()))
  <div class="row justify-content-center">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">Mantenimientos seleccionados: {{ $mantenimientos->count() }}</div>
        @if (!empty($fechaInicial) && !empty($fechaFinal))
        <div class="alert alert-warning" role="alert">Entre fechas: {{ date('Y/m/d', strtotime($fechaInicial)) }} a {{ date('Y/m/d', strtotime($fechaFinal)) }}</div>
        @else
        <div class="alert alert-warning" role="alert">Entre fechas: Todo</div>
        @endif
        <div class="card-body">          
        <a href="{{ route('mantenimientos.create') }}" class="btn btn-primary btn-sm">Nuevo</a>
          <br><br>

          <form action="{{ route('mantenimientos.index') }}" method="get" enctype="multipart/form-data">
            @csrf
            <div class="row">
              <div class="col">Fecha inicial
                <input id="fecha_inicial" type="date" class="form-control" name="fecha_inicial" value="">
              </div>
              <div class="col">Fecha final
                <input id="fecha_final" type="date" class="form-control" name="fecha_final" value="">
              </div>

              <div class="col">Seleccionar campo
              <select name="campo" id="campo" class="form-control">                  
                  <option value="codigo_equipo" selected>Codigo</option>
                  <option value="nombre_equipo">Nombre</option>
                </select>
              </div>
              <div class="col">Digitar campo
                <input id="texto" type="text" class="form-control" name="texto">
              </div>


              <div class="col">
                <br>
                <button type="submit" class="btn btn-success btn-sm form-control">
                  {{ __('Filtrar') }}
                </button>
              </div>
            </div>
            <br>

          </form>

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
                <th></th>
              </tr>
            </thead>

            <tbody>
              @forelse ($mantenimientos as $mantenimiento)
              <tr>
                <td>{{ $mantenimiento->id }}</td>
                <td>{{ \Carbon\Carbon::parse($mantenimiento->fecha_mantenimiento)->format('Y/m/d')}}</td>
                <td>{{ $mantenimiento->codigo_equipo }}</td>
                <td>
                  <?php
                  if (strlen($mantenimiento->nombre_equipo) > 20) {
                    echo substr($mantenimiento->nombre_equipo, 0, 20) . "...";
                  } else {
                    echo $mantenimiento->nombre_equipo;
                  }
                  ?>
                </td>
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
                  <a href="{{ route('mantenimientos.show', $mantenimiento->id) }}" class="btn btn-sm btn-success">
                    Ver
                  </a>
                  <a href="{{ route('mantenimientos.edit', $mantenimiento->id) }}" class="btn btn-sm btn-success">
                    Editar
                  </a>
                  <form action="{{ route('mantenimientos.destroy', $mantenimiento->id) }}" method="POST" style="display: inline-block;">
                    @method('DELETE')
                    @csrf

                    <button type="submit" onclick="return confirm('BORRAR - Está seguro?')" class="btn btn-sm btn-danger">
                      Borrar
                    </button>
                  </form>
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