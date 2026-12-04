<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Course
 * 
 * @property int $id
 * @property int $coursecode
 * @property string $description
 * @property int $credits
 *
 * @package App\Models
 */
class Course extends Model
{
	protected $table = 'course';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int',
		'coursecode' => 'int',
		'credits' => 'int'
	];

	protected $fillable = [
		'id',
		'coursecode',
		'description',
		'credits'
	];
}
