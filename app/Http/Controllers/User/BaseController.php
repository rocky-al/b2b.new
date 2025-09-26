<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\AuthorCategory;
use Illuminate\Support\Facades\Auth;

class BaseController extends Controller
{
    protected $user_details;

    public function getAuthorDetails()
    {
        if (!$this->user_details) {
            $user = Auth::guard('author')->user();

            if ($user) {
                $user = $user->toArray();
                $this->user_details['user'] = $user;

                $author_detail = Author::where(array('user_id' => $user['id']))->first();

                $author_category_detail = AuthorCategory::where(array('user_id' => $user['id']))->with('category')->get();

                $this->user_details['user']['author_detail'] = (!is_null($author_detail)) ? $author_detail->toArray() : [];

                $this->user_details['user']['author_category_detail'] = ($author_category_detail->isNotEmpty()) ? $author_category_detail->toArray() : [];
            }
        }

        return $this->user_details;
    }
}
