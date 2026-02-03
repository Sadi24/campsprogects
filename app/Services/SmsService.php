<?php

namespace App\Services;

use Twilio\Rest\Client;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected $mode;
    protected $client;
    protected $from;

    public function __construct()
    {
        $this->mode = env('SMS_MODE', 'twilio');

        // if ($this->mode === 'twilio') {
            $this->client =  new Client(
                config('services.twilio.sid'),
                config('services.twilio.token')
            );
            $this->from =config('services.twilio.from');
        // }
    }

    public function send($to, $message)
    {
        if ($this->mode === 'fake') {
            Log::info('FAKE SMS', [
                'to' => $to,
                'message' => $message
            ]);
            return true;
        }
        return $this->client->messages->create($to, [
            'from' => $this->from,
            'body' => $message
        ]);
    }
}
