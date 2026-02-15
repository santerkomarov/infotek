<?php

namespace app\widgets;

use Yii;
use yii\base\Widget;
use yii\bootstrap5\Alert as BsAlert;

/**
 * Minimal flash alert widget similar to basic template.
 */
final class Alert extends Widget
{
    public function run(): string
    {
        $session = Yii::$app->session;
        $flashes = $session->getAllFlashes();

        $out = '';
        foreach ($flashes as $type => $message) {
            $out .= BsAlert::widget([
                'options' => ['class' => 'alert-' . $type],
                'body' => $message,
            ]);
            $session->removeFlash($type);
        }
        return $out;
    }
}
