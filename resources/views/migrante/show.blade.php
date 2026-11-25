@extends('layouts.app')

@section('template_title')
    {{ $migrante->name ?? 'Show Migrante' }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">Show Migrante</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('migrantes.index') }}"> Back</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Numero:</strong>
                            {{ $migrante->numero }}
                        </div>
                        <div class="form-group">
                            <strong>Nombre Completo:</strong>
                            {{ $migrante->nombre_completo }}
                        </div>
                        <div class="form-group">
                            <strong>Npi:</strong>
                            {{ $migrante->npi }}
                        </div>
                        <div class="form-group">
                            <strong>Nucleo:</strong>
                            {{ $migrante->nucleo }}
                        </div>
                        <div class="form-group">
                            <strong>Nna Edad:</strong>
                            {{ $migrante->nna_edad }}
                        </div>
                        <div class="form-group">
                            <strong>Mayor Edad:</strong>
                            {{ $migrante->mayor_edad }}
                        </div>
                        <div class="form-group">
                            <strong>Genero:</strong>
                            {{ $migrante->genero }}
                        </div>
                        <div class="form-group">
                            <strong>Nacionalidad:</strong>
                            {{ $migrante->nacionalidad }}
                        </div>
                        <div class="form-group">
                            <strong>Tipologia:</strong>
                            {{ $migrante->tipologia }}
                        </div>
                        <div class="form-group">
                            <strong>Plan Movilidad:</strong>
                            {{ $migrante->plan_movilidad }}
                        </div>
                        <div class="form-group">
                            <strong>Fecha Ingreso:</strong>
                            {{ $migrante->fecha_ingreso }}
                        </div>
                        <div class="form-group">
                            <strong>Fecha Salida:</strong>
                            {{ $migrante->fecha_salida }}
                        </div>
                        <div class="form-group">
                            <strong>Locker:</strong>
                            {{ $migrante->locker }}
                        </div>
                        <div class="form-group">
                            <strong>Bodega:</strong>
                            {{ $migrante->bodega }}
                        </div>
                        <div class="form-group">
                            <strong>Observaciones:</strong>
                            {{ $migrante->observaciones }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
