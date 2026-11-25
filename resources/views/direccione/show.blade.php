@extends('layouts.app')

@section('template_title')
    {{ $direccione->name ?? 'Show Direccione' }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">Show Direccione</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('direcciones.index') }}"> Back</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Cliente Id:</strong>
                            {{ $direccione->cliente_id }}
                        </div>
                        <div class="form-group">
                            <strong>Direccion:</strong>
                            {{ $direccione->direccion }}
                        </div>
                        <div class="form-group">
                            <strong>Referencia:</strong>
                            {{ $direccione->referencia }}
                        </div>
                        <div class="form-group">
                            <strong>Ciudad:</strong>
                            {{ $direccione->ciudad }}
                        </div>
                        <div class="form-group">
                            <strong>Zona:</strong>
                            {{ $direccione->zona }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
