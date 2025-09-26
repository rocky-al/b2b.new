<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use DB;

class Page extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'alias',
        'content'
    ];

    public function paginate($count = 10, $formData = array(), $sorting = array())
    {

        $where_array = array();

        if (!empty($formData)) {
            if (isset($formData['title']) && !empty($formData['title'])) {
                $query = $this->where($where_array)
                    ->where('title', 'LIKE', '%' . $formData['title'] . '%');
            } else {
                $query = $this->where($where_array);
            }

            return $query->orderBy($sorting['sortBy'], $sorting['sortOrder'])->paginate($count);
        } else {
            return $this->orderBy($sorting['sortBy'], $sorting['sortOrder'])->paginate($count);
        }
    }
}
