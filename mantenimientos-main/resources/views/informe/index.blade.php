@extends('layouts.app')
@section('content')
<div class="container">
  @if( !is_null(Auth::user()))
  <div class="row justify-content-center">
    <div class="col-md-8">

      <div class="card">
        <div class="card-header">{{ __('Informe') }}</div>
        <div class="alert alert-warning" role="alert">Seleccione el rango de fechas para generar el reporte de mantenimientos.</div>

        <div class="card-body">
          <a href="{{ route('home') }}" class="btn btn-sm btn-primary">Volver</a>
          <br><br>

          <form action="{{ route('generar') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
              <div class="col">Fecha inicial
                <input id="fecha_inicial" type="date" class="form-control" name="fecha_inicial" value="" required>
              </div>
              <div class="col">Fecha final
                <input id="fecha_final" type="date" class="form-control" name="fecha_final" value="" required>
              </div>              
            </div>
            <br>
            <button type="submit" class="btn btn-success btn-sm">
              {{ __('Generar') }}
            </button>


          </form>




        </div>
      </div>
    </div>
  </div>
  @else
  <div></div>
  @endif
</div>
@endsection