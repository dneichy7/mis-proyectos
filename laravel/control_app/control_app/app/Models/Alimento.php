<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Alimento
 * 
 * @property int $idAlimento
 * @property string|null $nombre
 * @property int|null $cantidad_gramos
 * @property string|null $tipo_macronutriente
 * @property int|null $cantidad_proteina_gramos
 * @property int|null $cantidad_carbohidratos_gramos
 * @property int|null $cantidad_grasa_gramos
 *
 * @package App\Models
 */
class Alimento extends Model
{
	protected $table = 'alimento';
	protected $primaryKey = 'idAlimento';
	public $timestamps = false;

	protected $casts = [
		'cantidad_gramos' => 'int',
		'cantidad_proteina_gramos' => 'int',
		'cantidad_carbohidratos_gramos' => 'int',
		'cantidad_grasa_gramos' => 'int'
	];

	protected $fillable = [
		'nombre',
		'cantidad_gramos',
		'tipo_macronutriente',
		'cantidad_proteina_gramos',
		'cantidad_carbohidratos_gramos',
		'cantidad_grasa_gramos'
	];
}
