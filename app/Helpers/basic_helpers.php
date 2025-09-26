<?php
use Carbon\Carbon;
use Illuminate\Support\Str;

if (!function_exists('pr')) {
    function pr($arr, $isDie = false)
    {
        echo '<pre>';
        print_r($arr);
        echo '</pre>';
        if ($isDie == true) {
            die;
        }
    }
}

if (!function_exists('generateRandomString')) {
    function generateRandomString($length = 32)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }
}

if (!function_exists('assets_url')) {

    function assets_url($folder, $path)
    {
        $url = asset('assets/' . $folder . '/' . $path);

        return $url;
    }
}

if (!function_exists('convertToAppTimezone')) {
    /**
     * Convert UTC time to application timezone
     *
     * @param mixed $utcTime
     * @param string $format
     * @return string|null
     */
    function convertToAppTimezone($utcTime, $format = 'Y-m-d H:i:s')
    {
        if (empty($utcTime)) {
            return null;
        }

        try {
            // Check if $utcTime is an instance of MongoDB\BSON\UTCDateTime
            if ($utcTime instanceof \MongoDB\BSON\UTCDateTime) {
                // Convert MongoDB BSON UTCDateTime to timestamp
                $utcTime = $utcTime->toDateTime()->getTimestamp();
            }

            // Check if $utcTime is a numeric value (timestamp)
            if (is_numeric($utcTime)) {
                if (strlen($utcTime) > 10) {
                    // Convert milliseconds to seconds
                    $utcTime = $utcTime / 1000;
                }
                // Create Carbon instance from timestamp
                $parsedDate = Carbon::createFromTimestamp($utcTime);
            } else {
                // If $utcTime is not numeric, assume it's a date string
                $parsedDate = Carbon::parse($utcTime, 'UTC'); // Assume input is UTC if string
            }

            // Convert to application timezone and format
            $newDate = $parsedDate->setTimezone(config('app.timezone'))->format($format);
            $newDate = date($format, strtotime($newDate));
            return $newDate;
        } catch (\Exception $e) {
            // Log the error or return null for invalid inputs
            \Log::error("convertToAppTimezone error: {$e->getMessage()}");
            return null;
        }
    }
}

if (!function_exists('upload_files')) {

    function upload_files($filePath, $file, $file_name = '')
    {
        if (!empty($filePath) && !empty($file)) {

            $filePath = public_path('assets/uploads/' . $filePath);
            if ($file->move($filePath, $file_name)) {
                return true;
            } else {
                return false;
            }

            // move to s3
            /* if (Storage::disk('s3')->put($filePath, file_get_contents($file), ['ACL' => 'public-read'])) {
                return true;
            } else {
                return false;
            } */
        } else {
            return false;
        }
    }
}

if (!function_exists('get_files')) {

    function get_files($path)
    {
        if (!empty($path)) {

            // asset('assets/' . $folder . '/' . $path);
            if (asset('assets/uploads/' . $path)) {
                return asset('assets/uploads/' . $path);
            } else {
                return false;
            }

            // get from s3
            /* $file = Storage::disk('s3')->get($path);
            if (!empty($file)) {
                return env('AWS_ENDPOINT') . '/' . env('AWS_BUCKET') . '/' . $path;
            } else {
                return false;
            } */
        } else {
            return false;
        }
    }
}

if (!function_exists('unlink_files')) {
    function unlink_files($path)
    {
        if (!empty($path)) {

            $path = public_path('assets/uploads/' . $path);
            if (unlink($path)) {
                return true;
            } else {
                return false;
            }

            // unlink from s3
            /* if (Storage::disk('s3')->delete($path)) {
                return true;
            } else {
                return false;
            } */
        } else {
            return false;
        }
    }
}

if (!function_exists('created_at')) {
    function created_at()
    {
        return date('Y-m-d H:i:s');
    }
}

if (!function_exists('generateActivationToken')) {
    function generateActivationToken($length = 40)
    {
        return Str::random($length);
    }
}

if (!function_exists('transactionStatus')) {
    function transactionStatus()
    {
        $status = [
            'completed' => 'Completed',
            'pending' => 'Pending',
            'failed' => 'Failed',
            'refund_requested' => 'Refund Requested',
            'refunded' => 'Refunded',
        ];
        return $status;
    }
}

if (!function_exists('transactionType')) {
    function transactionType()
    {
        $types = [
            'credit_card_bill' => 'Credit Card Bill',
            'electricity_bill' => 'Electricity Bill',
            'gas_bill' => 'Gas Bill',
            'mobile_recharge' => 'Mobile Recharge',
            'dth_recharge' => 'DTH Recharge',
            'water_bill' => 'Water Bill',
            'broadband_bill' => 'Broadband Bill',
            'landline_bill' => 'Landline Bill',
            'loan_payment' => 'Loan Payment',
            'insurance_payment' => 'Insurance Payment',
        ];
        return $types;
    }
}