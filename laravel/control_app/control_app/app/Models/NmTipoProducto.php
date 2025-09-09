<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class NmTipoProducto
 * 
 * @property int $idTipoProducto
 * @property string|null $descripcion
 *
 * @package App\Models
 */
class NmTipoProducto extends Model
{
	protected $table = 'nm_tipo_producto';
	protected $primaryKey = 'idTipoProducto';
	public $timestamps = false;

	protected $fillable = [
		'descripcion'
	];
}
