<?php

namespace App\Notifications;

use App\Models\Note;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NotePublished extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Note $note)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your note has been published')
            ->greeting('Hello, '.$notifiable->name.'!')
            ->line('Your new note was saved:')
            ->line(str($this->note->description)->limit(120)->toString())
            ->action('View note', url('/notes/'.$this->note->id))
            ->line('Thank you for using Notes App!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'note_id' => $this->note->id,
            'description' => str($this->note->description)->limit(120)->toString(),
        ];
    }
}
