<?php

namespace App\Jobs;

use App\Mail\sendEmail;
use App\Models\Journal;
use App\Models\Setting;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Log;
use Mail;

class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $users;
    protected $notificationData;
    protected $attachment;

    /**
     * Create a new job instance.
     */
    public function __construct(array $users, array $notificationArray, $attachmentPath = null)
    {
        $this->users = $users;
        $this->notificationData = $notificationArray;
        $this->attachment = $attachmentPath;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {

            $setting = Setting::first();

            if ($this->notificationData['notification_type'] == 'manuscript_submission_request') {

                try {
                    foreach ($this->users as $author) {

                        $mail_data['author_name'] = $author['name'];
                        $mail_data['category_name'] = $this->notificationData['category_name'];
                        $mail_data['submission_deadline'] = '';
                        $mail_data['submission_link'] = route('author.book.add', ['invitation_id' => $this->notificationData['invitation_id']]);
                        $mail_data['guidelines_link'] = '';
                        $mail_data['support_email'] = $setting->email;

                        $subject = "Manuscript Submission Request";

                        $viewPage = 'admin.includes.mails.manuscript_submission_request';

                        Mail::to($author['email'])->send(new sendEmail($mail_data, $subject, $viewPage));

                        Log::info('Success in SendEmailJob (manuscript_submission_request): Email sent', [
                            'users' => $author,
                            'notificationData' => $this->notificationData,
                        ]);
                    }
                } catch (Exception $e) {
                    // Log unexpected errors
                    Log::error('Error in SendPushNotificationJob (manuscript_submission_request): ' . $e->getMessage(), [
                        'users' => $this->users,
                        'notificationData' => $this->notificationData,
                    ]);
                }

            } else if ($this->notificationData['notification_type'] == 'journal_bulk_action') {

                try {
                    foreach ($this->users as $journal_id) {
                        $id = $journal_id;

                        $journal_detail = Journal::where('id', $id)->with('user')->first()->toArray();

                        $subject = "Journal Accepted Notification";

                        $viewPage = 'admin.includes.mails.book_acceptation_mail';

                        $statusLogStatus = BOOK_STATUS_ADMIN_ACCEPTED;

                        $attach_file = '';

                        Journal::where('id', $id)->update(array('status' => $statusLogStatus));

                        $mail_data['author_name'] = $journal_detail['user']['name'];
                        $mail_data['book_title'] = $journal_detail['proposed_name'];
                        $mail_data['notes'] = $journal_array['notes'] ?? "";
                        $mail_data['support_email'] = $setting->email;
                        $mail_data['is_journal'] = 1;

                        Mail::to($journal_detail['user']['email'])->send(new sendEmail($mail_data, $subject, $viewPage, $attach_file));

                        Log::info('Success in SendEmailJob (journal_bulk_action): Email sent', [
                            'users' => $journal_id,
                            'notificationData' => $this->notificationData,
                        ]);
                    }
                } catch (Exception $e) {
                    // Log unexpected errors
                    Log::error('Error in SendPushNotificationJob (journal_bulk_action): ' . $e->getMessage(), [
                        'users' => $this->users,
                        'notificationData' => $this->notificationData,
                    ]);
                }
            } else if ($this->notificationData['notification_type'] == 'newsletter_to_publisher') {

                try {
                    foreach ($this->users as $email) {

                        $mail_data['newsletter_content'] = $this->notificationData['newsletter_content'];
                        $mail_data['support_email'] = $setting->email;

                        $subject = $this->notificationData['subject'];

                        $viewPage = 'admin.includes.mails.newsletter_to_publisher';

                        Mail::to($email)->send(new sendEmail($mail_data, $subject, $viewPage));

                        Log::info('Success in SendEmailJob (newsletter_to_publisher): Email sent', [
                            'users' => $email,
                            'notificationData' => $this->notificationData,
                        ]);
                    }
                } catch (Exception $e) {
                    // Log unexpected errors
                    Log::error('Error in SendPushNotificationJob (newsletter_to_publisher): ' . $e->getMessage(), [
                        'users' => $this->users,
                        'notificationData' => $this->notificationData,
                    ]);
                }
            }

        } catch (Exception $e) {
            // Log unexpected errors
            Log::error('Error in SendEmailJob: ' . $e->getMessage(), [
                'users' => $this->users,
                'notificationData' => $this->notificationData,
            ]);
        }
    }
}
