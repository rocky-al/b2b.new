<?php

namespace App\Mail;

use App\Models\EmailTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Support\Facades\Storage;
use Illuminate\Mail\Mailables\Attachment;
use Log;

class sendEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $mailData;
    public $subject;
    public $viewPage;
    public $attachmentPath; // Holds the attachment file path if available

    /**
     * Create a new message instance.
     */
    public function __construct($mailData, $subject, $view, $attachmentPath = '')
    {
        if (isset($mailData['email_type']) && !empty($mailData['email_type'])) {
            $email_data = EmailTemplate::where(['type' => $mailData['email_type']])->first();
            $mailData['email_content'] = $email_data->email_content;
            $subject = $email_data->email_subject ?? $subject;
            // Log::info('email_data: ', ['email_data' => $email_data]);
        }
        $this->mailData = $mailData;
        $this->subject = $subject;
        $this->viewPage = $view;
        $this->attachmentPath = $attachmentPath; // Assign the optional attachment path
        Log::info('sendEmail mailable class 34, Attachment file path:', ['attachmentPath' => $this->attachmentPath]);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subject,
            from: new Address(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME')),
            replyTo: [
                new Address(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'))
            ]
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: $this->viewPage,
            with: [
                'mailData' => $this->mailData,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        if (!empty($this->attachmentPath) && file_exists($this->attachmentPath)) {

            Log::info('Attaching file', [
                'path' => $this->attachmentPath,
                'mime' => mime_content_type($this->attachmentPath),
            ]);

            return [
                Attachment::fromPath($this->attachmentPath)
                    ->as(basename($this->attachmentPath)) // e.g. invoice-123.pdf
                    ->withMime(mime_content_type($this->attachmentPath)) // should resolve to 'application/pdf'
            ];
        }

        return [];
    }

}