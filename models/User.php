<?php

namespace app\models;

use Yii;
use app\models\Users;
use yii\web\IdentityInterface;

class User extends \yii\base\BaseObject implements IdentityInterface
{
    public $id;
    public $username;
    public $password_hash; // matches the DB column
    public $authKey;
    public $accessToken;

    /**
     * Find user by ID
     */
    public static function findIdentity($id)
    {
        $record = Users::findOne(['user_id' => $id, 'status' => 1]);
        return $record ? new static([
            'id' => $record->user_id,
            'username' => $record->username,
            'password_hash' => $record->password_hash,
        ]) : null;
    }

    /**
     * Find user by Access Token
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        $record = Users::findOne(['accessToken' => $token]);
        return $record ? new static([
            'id' => $record->user_id,
            'username' => $record->username,
            'password_hash' => $record->password_hash,
            'accessToken' => $record->accessToken,
        ]) : null;
    }

    /**
     * Find user by username
     */
    public static function findByUsername($username)
    {
        $record = Users::findOne(['username' => $username, 'status' => 1]);
        return $record ? new static([
            'id' => $record->user_id,
            'username' => $record->username,
            'password_hash' => $record->password_hash,
        ]) : null;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->authKey;
    }

    public function validateAuthKey($authKey)
    {
        return $this->authKey === $authKey;
    }

    /**
     * Validate SHA2 password
     */
    public function validatePassword($password)
    {
        return hash('sha256', $password) === $this->password_hash;
    }
}
