<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Testy
 * 
 * @property int $id
 * @property string|null $name
 * @property int|null $price
 *
 * @package App\Models
 */
class Testy extends Model
{
	protected $table = 'testy';
	public $timestamps = false;

	protected $casts = [
		'price' => 'int'
	];

	protected $fillable = [
		'name',
		'price'
	];
}
