<?php

namespace app\controllers;

use Yii;
use app\models\Author;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;

class AuthorController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['create', 'update', 'delete'],
                'rules' => [['allow' => true, 'actions' => ['create', 'update', 'delete'], 'roles' => ['@']]],
            ],
        ];
    }

    public function actionIndex()
    {
        return $this->asJson(Author::find()->all());
    }
    public function actionView($id)
    {
        $m = Author::find()->with('books')->where(['id' => $id])->one();
        if (!$m) throw new NotFoundHttpException;
        return $this->asJson($m);
    }
    public function actionCreate()
    {
        $m = new Author();
        if ($m->load(Yii::$app->request->post(), '') && $m->save()) return $this->asJson(['id' => $m->id]);
        return $this->asJson(['errors' => $m->errors], 422);
    }
    public function actionUpdate($id)
    {
        $m = Author::findOne($id);
        if (!$m) throw new NotFoundHttpException;
        if ($m->load(Yii::$app->request->post(), '') && $m->save()) return $this->asJson(['success' => true]);
        return $this->asJson(['errors' => $m->errors], 422);
    }
    public function actionDelete($id)
    {
        $m = Author::findOne($id);
        if (!$m) throw new NotFoundHttpException;
        $m->delete();
        return $this->asJson(['success' => true]);
    }
}
