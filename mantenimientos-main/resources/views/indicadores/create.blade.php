@extends('layouts.app')

@section('content')
<div class="container">
    @if( !is_null(Auth::user()))
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Agregar nuevo registro de mantenimiento') }}</div>
                <div class="card-body">
                    <form action="{{ route('indicadores.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group row">
                            <label for="fecha" class="col-md-3 col-form-label text-md-right">{{ __('Año - Mes') }}</label>

                            <div class="col-md-7">                            
                                <input id="fecha" type="month" class="form-control" name="fecha" value="" required>

                                @error('fecha')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="programados" class="col-md-3 col-form-label text-md-right">{{ __('Mantenimientos Programados') }}</label>
                            <div class="col-md-7">
                                <input id="programados" type="text" class="form-control @error('programados') is-invalid @enderror" name="programados" value="{{ old('programados') }}" required autocomplete="nombre" autofocus>
                                @error('programados')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-7 offset-md-3">
                                <button type="submit" class="btn btn-success btn-sm">
                                    {{ __('Guardar') }}
                                </button>
                                <a href="{{ route('indicadores.index') }}" class="btn btn-sm btn-primary">Volver</a>
                            </div>
                        </div>


                    </form>
                </div>
            </div>
        </div>
    </div>
    @else
    <div>@include('layouts.back')</div>
    @endif
</div>
@endsection