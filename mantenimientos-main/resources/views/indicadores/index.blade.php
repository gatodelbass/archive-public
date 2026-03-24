@extends('layouts.app')
@section('content')
<div class="container">
  @if( !is_null(Auth::user()))
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-header">{{ __('Indicadores') }}</div>
        <div class="alert alert-warning" role="alert">Registro de mantenimientos programados por año-mes</div>

        <div class="card-body">
          <a href="{{ route('indicadores.create') }}" class="btn btn-primary btn-sm">Nuevo</a>
          <br><br>
          <table class="table table-sm">
            <thead>
              <tr>
                <th>Id</th>
                <th>Periodo</th>                
                <th>Mantenimientos Programados</th>                
                <th></th>
              </tr>
            </thead>

            <tbody>            
              @forelse ($indicadores as $indicador)
              <?php
                $mes = ltrim(\Carbon\Carbon::parse($indicador->periodo)->format('m'), '0');
              ?>
              <tr>
                <td>{{ $indicador->id }}</td>
                <td>{{ \Carbon\Carbon::parse($indicador->periodo)->format('Y') }} - {{ $meses[$mes] }}</td>               
                <td>{{ $indicador->mantenimientos_programados }}</td>                
                

                <td>                  
                  <a href="{{ route('indicadores.edit', $indicador->id) }}" class="btn btn-sm btn-success">
                    Editar
                  </a>
                  <form action="{{ route('indicadores.destroy', $indicador->id) }}" method="POST" style="display: inline-block;">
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
                <td colspan="4">No existen registros de indicador creados.</td>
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