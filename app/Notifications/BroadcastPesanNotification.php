<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;

class BroadcastPesanNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $pesan;

    public function __construct($pesan)
    {
        $this->pesan = $pesan;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toArray($notifiable)
    {
        return [
            'pesan' => $this->pesan,
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'pesan' => $this->pesan,
        ]);
    }
}
