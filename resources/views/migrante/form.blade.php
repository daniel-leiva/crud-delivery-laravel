<div class="box box-info padding-1">
    <div class="box-body">
        
        <div class="form-group">
            {{ Form::label('numero') }}
            {{ Form::text('numero', $migrante->numero, ['class' => 'form-control' . ($errors->has('numero') ? ' is-invalid' : ''), 'placeholder' => 'Numero']) }}
            {!! $errors->first('numero', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('nombre_completo') }}
            {{ Form::text('nombre_completo', $migrante->nombre_completo, ['class' => 'form-control' . ($errors->has('nombre_completo') ? ' is-invalid' : ''), 'placeholder' => 'Nombre Completo']) }}
            {!! $errors->first('nombre_completo', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('npi') }}
            {{ Form::text('npi', $migrante->npi, ['class' => 'form-control' . ($errors->has('npi') ? ' is-invalid' : ''), 'placeholder' => 'Npi']) }}
            {!! $errors->first('npi', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('nucleo') }}
            {{ Form::text('nucleo', $migrante->nucleo, ['class' => 'form-control' . ($errors->has('nucleo') ? ' is-invalid' : ''), 'placeholder' => 'Nucleo']) }}
            {!! $errors->first('nucleo', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('nna_edad') }}
            {{ Form::text('nna_edad', $migrante->nna_edad, ['class' => 'form-control' . ($errors->has('nna_edad') ? ' is-invalid' : ''), 'placeholder' => 'Nna Edad']) }}
            {!! $errors->first('nna_edad', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('mayor_edad') }}
            {{ Form::text('mayor_edad', $migrante->mayor_edad, ['class' => 'form-control' . ($errors->has('mayor_edad') ? ' is-invalid' : ''), 'placeholder' => 'Mayor Edad']) }}
            {!! $errors->first('mayor_edad', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('genero') }}
            {{ Form::text('genero', $migrante->genero, ['class' => 'form-control' . ($errors->has('genero') ? ' is-invalid' : ''), 'placeholder' => 'Genero']) }}
            {!! $errors->first('genero', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('nacionalidad') }}
            {{ Form::text('nacionalidad', $migrante->nacionalidad, ['class' => 'form-control' . ($errors->has('nacionalidad') ? ' is-invalid' : ''), 'placeholder' => 'Nacionalidad']) }}
            {!! $errors->first('nacionalidad', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('tipologia') }}
            {{ Form::text('tipologia', $migrante->tipologia, ['class' => 'form-control' . ($errors->has('tipologia') ? ' is-invalid' : ''), 'placeholder' => 'Tipologia']) }}
            {!! $errors->first('tipologia', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('plan_movilidad') }}
            {{ Form::text('plan_movilidad', $migrante->plan_movilidad, ['class' => 'form-control' . ($errors->has('plan_movilidad') ? ' is-invalid' : ''), 'placeholder' => 'Plan Movilidad']) }}
            {!! $errors->first('plan_movilidad', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('fecha_ingreso') }}
            {{ Form::text('fecha_ingreso', $migrante->fecha_ingreso, ['class' => 'form-control' . ($errors->has('fecha_ingreso') ? ' is-invalid' : ''), 'placeholder' => 'Fecha Ingreso']) }}
            {!! $errors->first('fecha_ingreso', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('fecha_salida') }}
            {{ Form::text('fecha_salida', $migrante->fecha_salida, ['class' => 'form-control' . ($errors->has('fecha_salida') ? ' is-invalid' : ''), 'placeholder' => 'Fecha Salida']) }}
            {!! $errors->first('fecha_salida', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('locker') }}
            {{ Form::text('locker', $migrante->locker, ['class' => 'form-control' . ($errors->has('locker') ? ' is-invalid' : ''), 'placeholder' => 'Locker']) }}
            {!! $errors->first('locker', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('bodega') }}
            {{ Form::text('bodega', $migrante->bodega, ['class' => 'form-control' . ($errors->has('bodega') ? ' is-invalid' : ''), 'placeholder' => 'Bodega']) }}
            {!! $errors->first('bodega', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('observaciones') }}
            {{ Form::text('observaciones', $migrante->observaciones, ['class' => 'form-control' . ($errors->has('observaciones') ? ' is-invalid' : ''), 'placeholder' => 'Observaciones']) }}
            {!! $errors->first('observaciones', '<div class="invalid-feedback">:message</div>') !!}
        </div>

    </div>
    <div class="box-footer mt20">
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</div>