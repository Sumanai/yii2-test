<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\web\UploadedFile;

class Book extends ActiveRecord
{
    /** @var UploadedFile $coverFile */
    public $coverFile;
    public static function tableName()
    {
        return '{{%book}}';
    }
    public function behaviors()
    {
        return [TimestampBehavior::class];
    }
    public function rules()
    {
        return [
            [['title'], 'required'],
            [['description'], 'string'],
            [['year'], 'integer'],
            [['isbn'], 'string', 'max' => 20],
            [['cover'], 'string', 'max' => 255],
            [['coverFile'], 'file', 'extensions' => ['png', 'jpg', 'jpeg'], 'maxSize' => 1024 * 1024 * 3, 'skipOnEmpty' => true],
        ];
    }
    public function getAuthors()
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])->viaTable('{{%book_author}}', ['book_id' => 'id']);
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        if ($insert) {
            foreach ($this->authors as $author) {
                \app\components\SubscriptionNotifier::notifyAuthorSubscribers($author, $this);
            }
        }
    }
}
