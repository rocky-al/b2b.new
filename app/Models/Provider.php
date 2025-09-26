<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Provider extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'name',
        'status',
        'image'
    ];

    public function paginate($count = 10, $formData = [], $sorting = [])
    {
        $where_array = [];

        $query = $this->where($where_array);

        $query->when(!empty($formData['name']), function ($q) use ($formData) {
            $q->where('name', 'LIKE', '%' . $formData['name'] . '%');
        });

        $query->when(isset($formData['status']) && !empty($formData['status']), function ($q) use ($formData) {
            $q->where('status', $formData['status']);
        });

        $query->when(!empty($formData['created_at']), function ($q) use ($formData) {
            $q->whereDate('created_at', $formData['created_at']);
        });

        $query->when(!empty($formData['modified_date']), function ($q) use ($formData) {
            $q->whereDate('updated_at', $formData['modified_date']);
        });

        return $query->orderBy($sorting['sortBy'] ?? 'id', $sorting['sortOrder'] ?? 'desc')
            ->paginate($count);
    }

}
