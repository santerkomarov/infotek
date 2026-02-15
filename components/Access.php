<?php

namespace app\components;

use Yii;

final class Access
{
    public static function canAdmin(): bool
    {
        return Yii::$app->user->can('admin');
    }
}