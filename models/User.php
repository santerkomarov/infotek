<?php

namespace app\models;

use yii\web\IdentityInterface;

/**
 *  Заглушка администратора. Логин: admin, пароль: admin
 */
class User implements IdentityInterface
{
    private const USERS = [
        '100' => [
            'id'       => '100',
            'username' => 'admin',
            'password' => 'admin',
            'authKey'  => 'test100key',
        ],
    ];

    public string $id        = '';
    public string $username  = '';
    private string $password = '';
    private string $authKey  = '';

    public function __construct(array $data = [])
    {
        $this->id       = (string)($data['id'] ?? '');
        $this->username = (string)($data['username'] ?? '');
        $this->password = (string)($data['password'] ?? '');
        $this->authKey  = (string)($data['authKey'] ?? '');
    }

    public static function findIdentity($id): ?self
    {
        $key = (string)$id;
        return isset(self::USERS[$key]) ? new self(self::USERS[$key]) : null;
    }

    public static function findByUsername(string $username): ?self
    {
        foreach (self::USERS as $user) {
            if (strcasecmp($user['username'], $username) === 0) {
                return new self($user);
            }
        }
        return null;
    }

    public function validatePassword(string $password): bool
    {
        return $this->password === $password;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getAuthKey(): string
    {
        return $this->authKey;
    }

    public function validateAuthKey($authKey): bool
    {
        return $this->authKey === (string)$authKey;
    }

    public static function findIdentityByAccessToken($token, $type = null): ?self
    {
        return null;
    }
}
