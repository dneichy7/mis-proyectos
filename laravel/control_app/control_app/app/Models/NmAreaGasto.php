<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class NmAreaGasto
 * 
 * @property int $idAreaGasto
 * @property string|null $descripcion
 *
 * @package App\Models
 */
class NmAreaGasto extends Model
{
	protected $table = 'nm_area_gasto';
	protected $primaryKey = 'idAreaGasto';
	public $timestamps = false;

	protected $fillable = [
		'descripcion'
	];
}
