<?php

namespace app\models;

use yii\base\Model;

final class LoginForm extends Model
{
    public string $username = '';
    public string $password = '';

    private ?User $_user = null;

    public function rules(): array
    {
        return [
            [['username', 'password'], 'required'],
            ['password', 'validatePassword'],
        ];
    }

    public function validatePassword(string $attribute): void
    {
        if ($this->hasErrors()) {
            return;
        }

        $user = $this->getUser();
        if (!$user || !$user->validatePassword($this->password)) {
            $this->addError($attribute, 'Неверное имя пользователя или пароль.');
        }
    }

    public function login(): bool
    {
        if ($this->validate()) {
            return \Yii::$app->user->login($this->getUser(), 0);
        }
        return false;
    }

    public function getUser(): ?User
    {
        if ($this->_user === null) {
            $this->_user = User::findByUsername($this->username);
        }
        return $this->_user;
    }
}
