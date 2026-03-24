@extends('layouts.app')
@section('content')
<div class="container">
  @if( !is_null(Auth::user()))
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card">
        <div class="card-header">{{ __('Informe Cumplimiento') }}</div>
        <div class="alert alert-warning" role="alert">Seleccione el año para generar el reporte de cumplimiento.</div>

        <div class="card-body">
          <a href="{{ route('home') }}" class="btn btn-sm btn-primary">Volver</a>
          <br><br>

          <form action="{{ route('generarCumplimiento') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
              <div class="col">Fecha inicial
                <select name="anio" id="anio" class="form-control">
                  <option value="2019">2019</option>
                  <option value="2020">2020</option>
                  <option value="2021" selected>2021</option>
                  <option value="2022">2022</option>
                  <option value="2023">2023</option>
                  <option value="2024">2024</option>
                  <option value="2025">2025</option>
                </select>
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