<?php

namespace App\Mail;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PendingCommentNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Comment $comment)
    {
        $this->comment->loadMissing('episode.season');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Yeni yorum onay bekliyor - Kwami Kingdom',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.comments.pending',
        );
    }
}
