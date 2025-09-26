<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'email_name',
        'email_subject',
        'email_content',
        'email_keywords',
        'type',
    ];

    public function paginate($count = 10, $formData = array(), $sorting = array())
    {

        $where_array = array();

        if (!empty($formData)) {
            // pr($formData, 1);
            if (isset($formData['email_name']) && !empty($formData['email_name'])) {
                $query = $this->where($where_array)
                    ->where('email_name', 'LIKE', '%' . $formData['email_name'] . '%');
            } else {
                $query = $this->where($where_array);
            }

            return $query->orderBy($sorting['sortBy'], $sorting['sortOrder'])->paginate($count);
        } else {
            return $this->orderBy($sorting['sortBy'], $sorting['sortOrder'])->paginate($count);
        }
    }
}
