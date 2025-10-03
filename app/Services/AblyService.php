<?php

namespace App\Services;

use Ably\AblyRest;
use Exception;

class AblyService
{
    protected $ably;
    protected $channel;

    public function __construct()
    {
        $this->ably = new AblyRest(config('ably.key'));
        $this->channel = $this->ably->channel(config('ably.channel'));
    }

    public function publishMessage($data)
    {
        try {
            $this->channel->publish('new-message', $data);
            return true;
        } catch (Exception $e) {
            \Log::error('Ably publish error: ' . $e->getMessage());
            return false;
        }
    }

    // public function getToken()
    // {
    //     try {
    //         $tokenRequest = $this->ably->auth->requestToken();
    //         return $tokenRequest->token;
    //     } catch (Exception $e) {
    //         \Log::error('Ably token error: ' . $e->getMessage());
    //         return null;
    //     }
    // }
}