<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class IngredientesRecetum
 * 
 * @property int $idReceta
 * @property int $idAlimento
 * @property int|null $cantidad_gramos
 *
 * @package App\Models
 */
class IngredientesRecetum extends Model
{
	protected $table = 'ingredientes_receta';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idReceta' => 'int',
		'idAlimento' => 'int',
		'cantidad_gramos' => 'int'
	];

	protected $fillable = [
		'cantidad_gramos'
	];
}
