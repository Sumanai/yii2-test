<?php

namespace app\components;

use Yii;
use app\models\Author;
use app\models\Book;
use app\models\Subscription;

class SubscriptionNotifier
{
    public static function notifyAuthorSubscribers(Author $author, Book $book): void
    {
        /** @var Subscription[] */
        $subs = Subscription::find()->where(['author_id' => $author->id])->all();
        if (!$subs) {
            return;
        }

        foreach ($subs as $sub) {
            $phone = $sub->user->phone ?? $sub->phone ?? null;
            if (!$phone) {
                continue;
            }

            $message = "Новая книга: {$book->title} ({$book->year}) от {$author->full_name}";
            try {
                Yii::$app->smsPilot->send($phone, $message);
            } catch (\Throwable $e) {
                Yii::error("SMS send failed: {$e->getMessage()}", __METHOD__);
            }
        }
    }
}
