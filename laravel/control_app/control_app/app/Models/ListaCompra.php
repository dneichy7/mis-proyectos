<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ListaCompra
 * 
 * @property int $idListaCompra
 * @property Carbon|null $fecha_creada
 * @property Carbon|null $fecha_cerrada
 *
 * @package App\Models
 */
class ListaCompra extends Model
{
	protected $table = 'lista_compras';
	protected $primaryKey = 'idListaCompra';
	public $timestamps = false;

	protected $casts = [
		'fecha_creada' => 'datetime',
		'fecha_cerrada' => 'datetime'
	];

	protected $fillable = [
		'fecha_creada',
		'fecha_cerrada'
	];
}
