<?php

namespace app\models;

use yii\base\BaseObject;
use yii\web\IdentityInterface;

class User extends BaseObject implements IdentityInterface
{
    public $id;
    public $username;
    public $password;
    public $authKey;
    public $accessToken;

    public static function findIdentity($id)
    {
        $ar = MyUsers::findOne(['id' => $id]);
        if ($ar) {
            $user = new static();
            $user->id = $ar->id;
            $user->username = $ar->identifiant;
            $user->password = $ar->password;
            return $user;
        }
        return null;
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public static function findByUsername($username)
    {
        $ar = MyUsers::find()->where(['identifiant' => $username])->one();
        if ($ar) {
            $user = new static();
            $user->id = $ar->id;
            $user->username = $ar->identifiant;
            $user->password = $ar->password;
            return $user;
        }
        return null;
    }

    public static function findByIdentifiant($identifiant)
    {
        $ar = MyUsers::find()->where(['identifiant' => $identifiant])->one();
        if ($ar) {
            $user = new static();
            $user->id = $ar->id;
            $user->username = $ar->identifiant;
            $user->password = $ar->password;
            return $user;
        }
        return null;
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

    public function validatePassword($password)
    {
        return sha1($password) === $this->password;
    }
}