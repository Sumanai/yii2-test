<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\db\Query;

class ReportController extends Controller
{
    // доступен всем
    public function actionTopAuthors($year)
    {
        $year = (int)$year;
        $rows = (new Query())
            ->select(['a.id', 'a.full_name', 'book_count' => 'COUNT(b.id)'])
            ->from(['a' => '{{%author}}'])
            ->leftJoin('{{%book_author}} ba', 'ba.author_id = a.id')
            ->leftJoin('{{%book}} b', 'b.id = ba.book_id AND b.year = :year', [':year' => $year])
            ->groupBy('a.id')
            ->orderBy(['book_count' => SORT_DESC])
            ->limit(10)
            ->all();
        return $this->asJson($rows);
    }
}
