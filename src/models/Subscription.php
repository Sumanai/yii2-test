<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

class Subscription extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%subscription}}';
    }
    public function behaviors()
    {
        return [TimestampBehavior::class];
    }
    public function rules()
    {
        return [
            [['author_id'], 'required'],
            [['user_id'], 'integer'],
            [['phone'], 'match', 'pattern' => '/^\+?\d{10,15}$/'],
            [['author_id'], 'exist', 'targetClass' => Author::class, 'targetAttribute' => 'id'],
        ];
    }
    public function getAuthor()
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }
    public function getUser()
    {
        return $this->hasOne(\app\models\User::class, ['id' => 'user_id']);
    }
}
