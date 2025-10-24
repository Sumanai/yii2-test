<?php

namespace app\components;

use Yii;
use app\models\Author;
use app\models\Book;

class SubscriptionNotifier
{
    public static function notifyAuthorSubscribers(Author $author, Book $book)
    {
        $subs = \app\models\Subscription::find()
            ->where(['author_id' => $author->id])
            ->all();

        $emails = [];
        foreach ($subs as $s) {
            if ($s->user && $s->user->email) $emails[] = $s->user->email;
            elseif ($s->email) $emails[] = $s->email;
        }
        $emails = array_unique($emails);

        foreach ($emails as $email) {
            Yii::$app->mailer->compose()
                ->setTo($email)
                ->setFrom(Yii::$app->params['adminEmail'])
                ->setSubject("Новая книга от {$author->full_name}")
                ->setTextBody("Добавлена книга: {$book->title} ({$book->year}).")
                ->send();
        }
    }
}
