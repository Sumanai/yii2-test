<?php

namespace app\controllers;

use Yii;
use app\models\Book;
use app\models\Author;
use yii\web\Controller;
use yii\web\UploadedFile;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;

class BookController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['create', 'update', 'delete'],
                'rules' => [
                    ['allow' => true, 'actions' => ['create', 'update', 'delete'], 'roles' => ['@']], // только аутентифицированные
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $books = Book::find()->with('authors')->all();
        return $this->asJson($books);
    }

    public function actionView($id)
    {
        $book = Book::find()->with('authors')->where(['id' => $id])->one();
        if (!$book) throw new NotFoundHttpException('Not found');
        return $this->asJson($book);
    }

    public function actionCreate()
    {
        $model = new Book();
        if ($model->load(Yii::$app->request->post(), '')) {
            $model->coverFile = UploadedFile::getInstanceByName('coverFile');
            $tx = Yii::$app->db->beginTransaction();
            try {
                if ($model->save()) {
                    // authors: ожидается POST authors => [id,id] или new author names
                    $authorIds = Yii::$app->request->post('author_ids', []);
                    foreach ($authorIds as $aid) {
                        $a = Author::findOne($aid);
                        if ($a) Yii::$app->db->createCommand()->insert('{{%book_author}}', ['book_id' => $model->id, 'author_id' => $a->id])->execute();
                    }
                    // файл
                    if ($model->coverFile) {
                        $dir = Yii::getAlias('@webroot/uploads/covers');
                        if (!is_dir($dir)) mkdir($dir, 0755, true);
                        $fileName = $model->id . '_' . time() . '.' . $model->coverFile->extension;
                        $model->coverFile->saveAs("$dir/$fileName");
                        $model->cover = '/uploads/covers/' . $fileName;
                        $model->save(false);
                    }
                    $tx->commit();
                    return $this->asJson(['success' => true, 'id' => $model->id]);
                } else {
                    $tx->rollBack();
                    return $this->asJson(['success' => false, 'errors' => $model->errors], 422);
                }
            } catch (\Exception $e) {
                $tx->rollBack();
                throw $e;
            }
        }
        return $this->asJson(['error' => 'No data'], 400);
    }

    public function actionUpdate($id)
    {
        $model = Book::findOne($id);
        if (!$model) throw new NotFoundHttpException();
        if ($model->load(Yii::$app->request->post(), '')) {
            $model->coverFile = UploadedFile::getInstanceByName('coverFile');
            $tx = Yii::$app->db->beginTransaction();
            try {
                if ($model->save()) {
                    // обновление связей authors
                    $authorIds = Yii::$app->request->post('author_ids', []);
                    Yii::$app->db->createCommand()->delete('{{%book_author}}', ['book_id' => $model->id])->execute();
                    foreach ($authorIds as $aid) {
                        Yii::$app->db->createCommand()->insert('{{%book_author}}', ['book_id' => $model->id, 'author_id' => $aid])->execute();
                    }
                    if ($model->coverFile) {
                        $dir = Yii::getAlias('@webroot/uploads/covers');
                        if (!is_dir($dir)) mkdir($dir, 0755, true);
                        $fileName = $model->id . '_' . time() . '.' . $model->coverFile->extension;
                        $model->coverFile->saveAs("$dir/$fileName");
                        $model->cover = '/uploads/covers/' . $fileName;
                        $model->save(false);
                    }
                    $tx->commit();
                    return $this->asJson(['success' => true]);
                } else {
                    $tx->rollBack();
                    return $this->asJson(['success' => false, 'errors' => $model->errors], 422);
                }
            } catch (\Exception $e) {
                $tx->rollBack();
                throw $e;
            }
        }
        return $this->asJson($model);
    }

    public function actionDelete($id)
    {
        $model = Book::findOne($id);
        if (!$model) throw new NotFoundHttpException();
        $model->delete();
        return $this->asJson(['success' => true]);
    }
}
