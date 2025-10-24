<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

class Author extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%author}}';
    }
    public function behaviors()
    {
        return [TimestampBehavior::class];
    }
    public function rules()
    {
        return [['full_name', 'required'], ['full_name', 'string', 'max' => 255]];
    }
    public function getBooks()
    {
        return $this->hasMany(Book::class, ['id' => 'book_id'])->viaTable('{{%book_author}}', ['author_id' => 'id']);
    }
}
