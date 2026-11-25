<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Migrante
 *
 * @property $id
 * @property $numero
 * @property $nombre_completo
 * @property $npi
 * @property $nucleo
 * @property $nna_edad
 * @property $mayor_edad
 * @property $genero
 * @property $nacionalidad
 * @property $tipologia
 * @property $plan_movilidad
 * @property $fecha_ingreso
 * @property $fecha_salida
 * @property $locker
 * @property $bodega
 * @property $observaciones
 * @property $created_at
 * @property $updated_at
 *
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Migrante extends Model
{
    
    static $rules = [
		'numero' => 'required',
		'nombre_completo' => 'required',
		'npi' => 'required',
		'nucleo' => 'required',
		'nna_edad' => 'required',
		'mayor_edad' => 'required',
		'genero' => 'required',
		'nacionalidad' => 'required',
		'tipologia' => 'required',
		'plan_movilidad' => 'required',
		'fecha_ingreso' => 'required',
		'fecha_salida' => 'required',
		'locker' => 'required',
		'bodega' => 'required',
		'observaciones' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['numero','nombre_completo','npi','nucleo','nna_edad','mayor_edad','genero','nacionalidad','tipologia','plan_movilidad','fecha_ingreso','fecha_salida','locker','bodega','observaciones'];



}
