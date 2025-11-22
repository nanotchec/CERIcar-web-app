<?php
namespace app\models;

use yii\db\ActiveRecord;

class MyUsers extends ActiveRecord
{
    public static function tableName()
    {
        return 'my_users'; 
    }

    public static function primaryKey()
    {
        return ['id'];
    }
}