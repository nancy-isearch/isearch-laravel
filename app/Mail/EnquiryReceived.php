<?php
// app/Mail/EnquiryReceived.php

namespace App\Mail;

use App\Models\Enquiry;
use App\Services\EnquiryService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class EnquiryReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Enquiry $enquiry) {}

    public function envelope(): Envelope
    {
        $subject = $this->enquiry->service === EnquiryService::JOB_APPLICATION
            ? 'New Job Application' . (filled($position = $this->enquiry->extra_data['position'] ?? null) ? ' - ' . $position : '') . ' from ' . $this->enquiry->name
            : 'New Enquiry from ' . $this->enquiry->name;

        return new Envelope(
            subject: $subject,
            replyTo: [$this->enquiry->email],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.enquiry-received',
        );
    }

    /** The applicant's resume (Careers apply form) */
    public function attachments(): array
    {
        $path = $this->enquiry->resumePath();
        if (! $path || ! Storage::disk('local')->exists($path)) {
            return [];
        }

        $name = 'Resume - ' . preg_replace('/[^\w\- ]+/u', '', $this->enquiry->name) . '.' . pathinfo($path, PATHINFO_EXTENSION);

        return [Attachment::fromStorageDisk('local', $path)->as($name)];
    }
}
