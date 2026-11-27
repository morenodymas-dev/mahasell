<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public mixed $subjectModel,
        public string $message,
        public string $url = ''
    ) {
        if (empty($this->url) && isset($subjectModel->id)) {
            $this->url = route('orders.show', $subjectModel->id);
        }
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message' => $this->message,
            'url' => $this->url,
        ];
    }
}