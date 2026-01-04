<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewMessageNotification extends Notification
{
    use Queueable;

    public $senderName;
    public $title;
    public $body;
    public $userId;

    public function __construct($senderName, $title, $body, $userId)
    {
        $this->senderName = $senderName;
        $this->title = $title;
        $this->body = $body;
        $this->userId = $userId;
    }

    public function via(object $notifiable): array
    {
        return ['database']; // Menambahkan database sebagai saluran
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'pengirim' => "{$this->senderName} - Admin.",
            'title' => "{$this->title}.",
            'body' => "{$this->body}.",
            'user_id' => $this->userId, // Menyimpan user_id dalam notifikasi
        ];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'pengirim' => "Pesan Baru Dari {$this->senderName}.",
            'title' => "{$this->title}.",
            'body' => "{$this->body}.",
            'user_id' => $this->userId, // Menyimpan user_id dalam notifikasi
        ];
    }
}
