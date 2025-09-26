<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'user_id',
        'transaction_id',
        'type',
        'amount',
        'status',
        'notes',
        'transaction_date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function paginate($count = 10, $formData = [], $sorting = [])
    {
        $query = $this->join('users', function ($join) {
            $join->on('users.id', '=', 'transactions.user_id')
                ->where('users.user_type', '=', USER);
        })
            ->select('transactions.*', 'users.name as user_name');

        $query->when(!empty($formData['transaction_id']), function ($q) use ($formData) {
            $q->where('transaction_id', 'like', '%' . $formData['transaction_id'] . '%');
        });

        $query->when(!empty($formData['type']), function ($q) use ($formData) {
            $q->where('type', $formData['type']);
        });

        $query->when(!empty($formData['status']), function ($q) use ($formData) {
            $q->where('status', $formData['status']);
        });

        $query->when(!empty($formData['user_name']), function ($q) use ($formData) {
            $q->where('users.name', 'like', '%' . $formData['user_name'] . '%');
        });

        $query->when(!empty($formData['created_at']), function ($q) use ($formData) {
            $q->whereDate('created_at', $formData['created_at']);
        });

        $sortBy = $sorting['sortBy'] ?? 'id';
        $sortOrder = $sorting['sortOrder'] ?? 'desc';

        $query->orderBy($sortBy, $sortOrder);

        return $query->paginate($count);
    }

}