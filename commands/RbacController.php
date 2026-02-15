<?php

namespace app\commands;

use Yii;
use yii\console\Controller;

final class RbacController extends Controller
{
    /**
     * Вызов: php yii rbac/init
     */
    public function actionInit(): int
    {
        $auth = Yii::$app->authManager;
        $auth->removeAll();

        $admin = $auth->createRole('admin');
        $admin->description = 'Администратор';
        $auth->add($admin);

        $auth->assign($admin, '100');

        $this->stdout("Роль 'admin' назначена пользователю id=100.");
        return 0;
    }
}
