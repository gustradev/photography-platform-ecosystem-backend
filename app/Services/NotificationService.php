<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;

class NotificationService
{
    public function sendBookingNotification(Booking $booking, string $event): void
    {
        $client = $booking->client;
        $photographer = $booking->photographer;

        switch ($event) {
            case 'created':
                $this->sendWhatsApp($photographer->user->whatsapp, "New booking request from {$client->name}");
                break;
            case 'accepted':
                $this->sendWhatsApp($client->whatsapp, "Your booking has been accepted by {$photographer->user->name}");
                break;
            case 'rejected':
                $this->sendWhatsApp($client->whatsapp, "Your booking request was declined by {$photographer->user->name}");
                break;
            case 'countered':
                $this->sendWhatsApp($client->whatsapp, "New counter offer from {$photographer->user->name}");
                break;
        }
    }

    public function sendWhatsApp(string $number, string $message): bool
    {
        return Http::post(config('services.whatsapp.url'), [
            'phone' => $number,
            'message' => $message,
        ])->successful();
    }

    public function sendEmail(User $user, string $subject, string $content): bool
    {
        Mail::raw($content, function ($message) use ($user, $subject) {
            $message->to($user->email)
                ->subject($subject);
        });

        return true;
    }
}