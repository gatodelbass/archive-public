@extends('layouts.app')
@section('content')

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <a href="{{ route('mantenimientos.index') }}" class="btn btn-sm btn-success">Volver</a>
      <br>
      <br>
      <table class="table table-sm table-bordered table-striped">
        <thead>
          <tr>
            <th></th>
            <th>Detalles del mantenimiento</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <th>Fecha</th>
            <td>{{ \Carbon\Carbon::parse($mantenimiento->fecha_mantenimiento)->format('Y/m/d')}}</td>
          </tr>
          <tr>
            <th>Código Equipo</th>
            <td>{{ $mantenimiento->codigo_equipo }}</td>
          </tr>
          <tr>
            <th>Nombre Equipo</th>
            <td>{{ $mantenimiento->nombre_equipo }}</td>
          </tr>
          <tr>
            <th>Observaciones</th>
            <td>{{ $mantenimiento->observacion }}</td>
          </tr>
          <tr>
            <td></td>
            <td>
              <table class="table table-sm" style="border: solid 0px !important;">
                <tr>
                  <th>Tipo Mantenimiento</th>
                  <td>Preventivo</td>
                  <td>Correctivo</td>
                </tr>
                <tr>
                  <td></td>
                  <td>@if($mantenimiento->tipo_mantenimiento == "Preventivo") X @endif</td>
                  <td>@if($mantenimiento->tipo_mantenimiento == "Correctivo") X @endif</td>
                </tr>
                <tr>
                  <th>Estado Mantenimiento</th>
                  <td>Ejecutado</td>
                  <td>No Ejecutado</td>
                </tr>
                <tr>
                  <td></td>
                  <td>@if($mantenimiento->estado_mantenimiento == "Ejecutado") X @endif</td>
                  <td>@if($mantenimiento->estado_mantenimiento == "No Ejecutado") X @endif</td>
                </tr>
                <tr>
                  <th>Tipo Trabajo</th>
                  <td>Interno</td>
                  <td>Externo</td>
                </tr>
                <tr>
                  <td></td>
                  <td>@if($mantenimiento->tipo_trabajo == "Interno") X @endif</td>
                  <td>@if($mantenimiento->tipo_trabajo == "Externo") X @endif</td>
                </tr>
              </table>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection