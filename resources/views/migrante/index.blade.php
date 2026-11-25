@extends('layouts.app')

@section('template_title')
    Migrante
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Migrante') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('migrantes.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
                                  {{ __('Create New') }}
                                </a>
                              </div>
                        </div>
                    </div>
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead">
                                    <tr>
                                        <th>No</th>
                                        
										<th>Numero</th>
										<th>Nombre Completo</th>
										<th>Npi</th>
										<th>Nucleo</th>
										<th>Nna Edad</th>
										<th>Mayor Edad</th>
										<th>Genero</th>
										<th>Nacionalidad</th>
										<th>Tipologia</th>
										<th>Plan Movilidad</th>
										<th>Fecha Ingreso</th>
										<th>Fecha Salida</th>
										<th>Locker</th>
										<th>Bodega</th>
										<th>Observaciones</th>
										<th>Creado</th>
										<th>Modificado</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($migrantes as $migrante)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
											<td>{{ $migrante->numero }}</td>
											<td>{{ $migrante->nombre_completo }}</td>
											<td>{{ $migrante->npi }}</td>
											<td>{{ $migrante->nucleo }}</td>
											<td>{{ $migrante->nna_edad }}</td>
											<td>{{ $migrante->mayor_edad }}</td>
											<td>{{ $migrante->genero }}</td>
											<td>{{ $migrante->nacionalidad }}</td>
											<td>{{ $migrante->tipologia }}</td>
											<td>{{ $migrante->plan_movilidad }}</td>
											<td>{{ $migrante->fecha_ingreso }}</td>
											<td>{{ $migrante->fecha_salida }}</td>
											<td>{{ $migrante->locker }}</td>
											<td>{{ $migrante->bodega }}</td>
											<td>{{ $migrante->observaciones }}</td>
											<td>{{ $migrante->created_at }}</td>
											<td>{{ $migrante->updated_at }}</td>

                                            <td>
                                                <form action="{{ route('migrantes.destroy',$migrante->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('migrantes.show',$migrante->id) }}"><i class="fa fa-fw fa-eye"></i> Show</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('migrantes.edit',$migrante->id) }}"><i class="fa fa-fw fa-edit"></i> Edit</a>
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-fw fa-trash"></i> Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {!! $migrantes->links() !!}
            </div>
        </div>
    </div>
@endsection
