<?php

namespace app\components;

use Yii;
use yii\base\Component;

class SmsPilotSender extends Component
{
    public bool $enabled  = false;
    public string $apiUrl = 'https://smspilot.ru/api.php';
    public string $apikey = '';
    public string $from   = 'INFORM';
    public string $lang   = 'ru';

    public static function fromParams(): self
    {
        $smsPilotParams = Yii::$app->params['smspilot'] ?? [];

        $smsPilot = new self();
        $smsPilot->enabled = (bool)($smsPilotParams['enabled'] ?? false);
        $smsPilot->apiUrl  = (string)($smsPilotParams['apiUrl'] ?? 'https://smspilot.ru/api.php');
        $smsPilot->apikey  = (string)($smsPilotParams['apikey'] ?? '');
        $smsPilot->from    = (string)($smsPilotParams['from'] ?? 'INFORM');
        $smsPilot->lang    = (string)($smsPilotParams['lang'] ?? 'ru');

        return $smsPilot;
    }

    /**
     * Отправка тестового СМС через API SMSPilot.
     */
    public function sendSms(string $phone, string $text): string|false
    {
        $url = $this->apiUrl
            . '?send=' . urlencode($text)
            . '&to=' . urlencode($phone)
            . '&from=' . urlencode($this->from)
            . '&apikey=' . urlencode($this->apikey)
            . '&format=json';

            return @file_get_contents($url);
    }
}