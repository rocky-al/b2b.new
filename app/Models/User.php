<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use DB;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_type',
        'name',
        'email',
        'phone_number',
        'password',
        'status',
        'last_login',
        'remember_token',
        'email_verified_at',
        'profile_photo'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function paginate($count = 10, $formData = [], $sorting = [])
    {
        $where_array = [];

        $query = $this->where($where_array);

        $query->when(!empty($formData['name']), function ($q) use ($formData) {
            $q->where('name', 'LIKE', '%' . $formData['name'] . '%');
        });

        $query->when(isset($formData['user_type']) && (is_array($formData['user_type']) || $formData['user_type'] >= '0'), function ($q) use ($formData) {
            if (is_array($formData['user_type'])) {
                $q->whereIn('user_type', $formData['user_type']);
            } else {
                $q->where('user_type', $formData['user_type']);
            }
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

        $query->when(Auth::guard('admin')->check(), function ($q) {
            $q->where('id', '!=', Auth::guard('admin')->user()->id);
        });

        return $query->orderBy($sorting['sortBy'] ?? 'id', $sorting['sortOrder'] ?? 'desc')
            ->paginate($count);
    }

}
