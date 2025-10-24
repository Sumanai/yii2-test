<?php

namespace app\controllers;

use Yii;
use app\models\Subscription;
use yii\web\Controller;

class SubscriptionController extends Controller
{
    public function actionSubscribe()
    {
        $data = Yii::$app->request->post();
        $authorId = $data['author_id'] ?? null;
        if (!$authorId) return $this->asJson(['error' => 'author_id required'], 400);
        $sub = new Subscription();
        $sub->author_id = $authorId;
        if (Yii::$app->user->isGuest) {
            $sub->phone = $data['phone'] ?? null;
            if (!$sub->phone) return $this->asJson(['error' => 'phone required for guests'], 400);
        } else {
            $sub->user_id = Yii::$app->user->id;
        }

        return $sub->save()
            ? $this->asJson(['success' => true, 'id' => $sub->id])
            : $this->asJson(['errors' => $sub->errors], 422);
    }

    public function actionUnsubscribe()
    {
        $data = Yii::$app->request->post();
        $authorId = $data['author_id'] ?? null;
        if (!$authorId) return $this->asJson(['error' => 'author_id required'], 400);
        if (Yii::$app->user->isGuest) {
            $phone = $data['phone'] ?? null;
            if (!$phone) return $this->asJson(['error' => 'phone required'], 400);
            $s = Subscription::findOne(['author_id' => $authorId, 'phone' => $phone]);
        } else {
            $s = Subscription::findOne(['author_id' => $authorId, 'user_id' => Yii::$app->user->id]);
        }

        if (!$s) return $this->asJson(['error' => 'subscription not found'], 404);
        $s->delete();
        return $this->asJson(['success' => true]);
    }
}
