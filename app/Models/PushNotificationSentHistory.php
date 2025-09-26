<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PushNotificationSentHistory extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'notification_id',
        'user_id',
        'type',
        'request',
        'response',
        'message',
        'send_via',
        'is_read'
    ];

    public function paginate($count = 10, $formData = array(), $sorting = array())
    {
        $where_array = array();

        if (!empty($formData)) {
            $query = $this->where($where_array);

            if (isset($formData['user_id']) && !empty($formData['user_id'])) {
                $query->where('user_id', $formData['user_id']);
            }

            return $query->orderBy($sorting['sortBy'], $sorting['sortOrder'])->paginate($count);
        } else {
            return $this->orderBy($sorting['sortBy'], $sorting['sortOrder'])->paginate($count);
        }
    }
}
