<?php

namespace app\services;

use app\components\SmsPilotSender;
use app\models\Subscription;

class SubscriptionService
{
    public function subscribeAndSendSms(Subscription $subscription, string $testPhone, string $text): string|false
    {
        $exists = Subscription::find()
            ->where(['author_id' => $subscription->author_id, 'phone' => $subscription->phone])
            ->exists();

        if (!$exists) {
            $subscription->save(false);
        }

        // SMS отправка на https://smspilot.ru/
        $sms = SmsPilotSender::fromParams();
        return $sms->sendSms($testPhone, $text);
    }
}
