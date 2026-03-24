@extends('layouts.app')

@section('content')
<div class="container">
    @if( !is_null(Auth::user()))
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Agregar nuevo registro de mantenimiento') }}</div>
                <div class="card-body">
                    <form action="{{ route('mantenimientos.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group row">
                            <label for="fecha" class="col-md-3 col-form-label text-md-right">{{ __('Fecha') }}</label>

                            <div class="col-md-7">
                                <input id="fecha" type="date" class="form-control @error('fecha') is-invalid @enderror" name="fecha" value="{{ old('fecha') }}" required autocomplete="fecha" autofocus>

                                @error('fecha')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="codigo" class="col-md-3 col-form-label text-md-right">{{ __('Código Equipo') }}</label>
                            <div class="col-md-7">
                                <input id="codigo" type="text" class="form-control @error('codigo') is-invalid @enderror" name="codigo" value="{{ old('codigo') }}" required autocomplete="nombre" autofocus>
                                @error('codigo')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="nombre" class="col-md-3 col-form-label text-md-right">{{ __('Nombre Equipo') }}</label>
                            <div class="col-md-7">
                                <input id="nombre" type="text" class="form-control @error('nombre') is-invalid @enderror" name="nombre" value="{{ old('nombre') }}" required autocomplete="nombre" autofocus>
                                @error('nombre')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="nombre" class="col-md-3 col-form-label text-md-right">{{ __('Observaciones') }}</label>
                            <div class="col-md-7">
                                <textarea class="form-control" name="observaciones" id="exampleFormControlTextarea1" rows="4"></textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="image" class="col-md-3 col-form-label text-md-right">{{ __('Tipo Mantenimiento') }}</label>
                            &nbsp;&nbsp;&nbsp;
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="tipo_mantenimiento" id="inlineRadio1" value="Preventivo" checked>
                                <label class="form-check-label" for="inlineRadio1">Preventivo</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="tipo_mantenimiento" id="inlineRadio2" value="Correctivo">
                                <label class="form-check-label" for="inlineRadio2">Correctivo</label>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="image" class="col-md-3 col-form-label text-md-right">{{ __('Estado Mantenimiento') }}</label>
                            &nbsp;&nbsp;&nbsp;
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="estado_mantenimiento" id="inlineRadio3" value="Ejecutado" checked>
                                <label class="form-check-label" for="inlineRadio3">Ejecutado</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="estado_mantenimiento" id="inlineRadio4" value="No Ejecutado">
                                <label class="form-check-label" for="inlineRadio4">No Ejecutado</label>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="image" class="col-md-3 col-form-label text-md-right">{{ __('Tipo Trabajo') }}</label>
                            &nbsp;&nbsp;&nbsp;
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="tipo_trabajo" id="inlineRadio5" value="Interno" checked>
                                <label class="form-check-label" for="inlineRadio5">Interno</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="tipo_trabajo" id="inlineRadio6" value="Externo">
                                <label class="form-check-label" for="inlineRadio6">Externo</label>
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-7 offset-md-3">
                                <button type="submit" class="btn btn-success btn-sm">
                                    {{ __('Guardar') }}
                                </button>
                                <a href="{{ route('mantenimientos.index') }}" class="btn btn-sm btn-primary">Volver</a>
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