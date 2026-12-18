<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class FcmService
{
    protected $messaging;

    public function __construct()
    {
        // Correct: Convert relative path to absolute path
        $serviceAccountFile = base_path(config('firebase.credentials.file'));

        if (!file_exists($serviceAccountFile)) {
            throw new \Exception("Firebase credentials file not found at: " . $serviceAccountFile);
        }

        $factory = (new Factory)
            ->withServiceAccount($serviceAccountFile);

        $this->messaging = $factory->createMessaging();
    }

    public function sendToToken(string $token, string $title, string $body, array $data = []): array
    {
        if (!$token) {
            return ['success' => false, 'message' => 'No FCM token provided'];
        }

        $notification = Notification::create($title, $body);

        $message = CloudMessage::withTarget('token', $token)
            ->withNotification($notification)
            ->withData($data);

        try {
            $result = $this->messaging->send($message);
            return ['success' => true, 'result' => $result];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString()
            ];
        }
    }

    public function sendMulticast(array $tokens, string $title, string $body, array $data = []): array
    {
        $notification = Notification::create($title, $body);

        $message = CloudMessage::new()
            ->withNotification($notification)
            ->withData($data);

        try {
            $report = $this->messaging->sendMulticast($message, $tokens);
            return ['success' => true, 'report' => $report];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString()
            ];
        }
    }
}
