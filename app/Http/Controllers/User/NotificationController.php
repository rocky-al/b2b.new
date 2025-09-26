<?php

namespace App\Http\Controllers\User;

use App\Models\PushNotificationSentHistory;
use Illuminate\Http\Request;

class NotificationController extends BaseController
{

    public function __construct()
    {
        $this->push_notification_sent_histories = resolve(PushNotificationSentHistory::class);
    }
    public function index(Request $request)
    {
        $currenturl = $request->segment(3);
        $author_details = $this->getAuthorDetails();
        $user_id = $author_details['user']['id'];
        // echo $currenturl;die;

        if ($currenturl == 'all') {
            $request->session()->forget('pushNotification_formData');
        } else {
            $formData = $request->input('formData');
            if (empty($formData)) {
                $formData = $request->session()->get('pushNotification_formData');
            }
            $request->session()->put('pushNotification_formData', $formData);
        }

        $formData = $request->session()->get('pushNotification_formData', '');

        if (!empty($formData)) {
            $formData['user_id'] = $user_id;
        } else {
            $formData = array('user_id' => $user_id);
        }

        $requestData = $request->all();

        $sortBy = $requestData['sort'] ?? 'id';
        $sortOrder = $requestData['order'] ?? 'desc';

        $sorting = array(
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder
        );

        $notifications = $this->push_notification_sent_histories->paginate(25, $formData, $sorting);

        $request->session()->put('pushNotificationLastPage', $notifications->currentPage());

        $title = 'Author Notification';

        return view('author.notifications.list', compact('title', 'notifications', 'formData', 'sorting'));
    }

    public function view(string $id)
    {
        $author_details = $this->getAuthorDetails();

        $check_notification = PushNotificationSentHistory::where('push_notification_sent_histories.id', $id)
            ->where('push_notification_sent_histories.user_id', $author_details['user']['id'])
            ->leftJoin('invitations as i', 'i.id', '=', 'push_notification_sent_histories.invitation_id')
            ->leftJoin('invitation_details as invitation_detail', 'i.id', '=', 'invitation_detail.invitation_id')
            // ->leftJoin('books AS b', 'i.id', '=', 'b.invitation_id')

            ->leftJoin('books AS b', function ($join) use ($author_details) {
                $userId = $author_details['user']['id'] ?? null;
                if (empty($userId)) {
                    $join->on('i.id', '=', 'b.invitation_id');
                } else {
                    $join->on('i.id', '=', 'b.invitation_id')
                        ->where('b.user_id', '=', $userId);
                }
            })
            ->select('push_notification_sent_histories.*', 'invitation_detail.status', 'b.title as book_title')
            ->first();
        if (is_null($check_notification)) {
            return redirect()->back()->with('error', 'Notification not found');
        }

        $notification = $check_notification->toArray();
        // pr($notification,1);

        if ($notification['is_read'] == '0') {
            PushNotificationSentHistory::where('id', $id)->where('user_id', $author_details['user']['id'])->update(array('is_read' => '1'));
        }

        $title = 'View Notification';

        return view('author.notifications.view', compact('title', 'notification'));
    }
}
