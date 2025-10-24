<?php

namespace app\controllers;

use Yii;
use app\models\Subscription;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class SubscriptionController extends Controller
{
    // public action для подписки
    public function actionSubscribe()
    {
        $data = Yii::$app->request->post();
        $authorId = $data['author_id'] ?? null;
        if (!$authorId) return $this->asJson(['error' => 'author_id required'], 400);
        $sub = new Subscription();
        $sub->author_id = $authorId;
        if (Yii::$app->user->isGuest) {
            $sub->email = $data['email'] ?? null;
            if (!$sub->email) return $this->asJson(['error' => 'email required for guests'], 400);
        } else {
            $sub->user_id = Yii::$app->user->id;
        }
        if ($sub->save()) return $this->asJson(['success' => true, 'id' => $sub->id]);
        return $this->asJson(['errors' => $sub->errors], 422);
    }

    // отписка
    public function actionUnsubscribe()
    {
        $data = Yii::$app->request->post();
        $authorId = $data['author_id'] ?? null;
        if (!$authorId) return $this->asJson(['error' => 'author_id required'], 400);
        if (Yii::$app->user->isGuest) {
            $email = $data['email'] ?? null;
            if (!$email) return $this->asJson(['error' => 'email required'], 400);
            $s = Subscription::findOne(['author_id' => $authorId, 'email' => $email]);
        } else {
            $s = Subscription::findOne(['author_id' => $authorId, 'user_id' => Yii::$app->user->id]);
        }
        if ($s) {
            $s->delete();
            return $this->asJson(['success' => true]);
        }
        return $this->asJson(['error' => 'subscription not found'], 404);
    }
}
