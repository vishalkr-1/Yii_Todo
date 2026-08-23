<?php

namespace app\controllers;

use app\models\Todo;
use yii\web\Controller;

class TodoController extends Controller
{
    public function actionIndex()
    {
        $todos = Todo::find()->all();

        return $this->render('index', [
            'todos' => $todos,
        ]);
    }
    public function actionCreate()
{
    $model = new Todo();

    if ($model->load(\Yii::$app->request->post()) && $model->save()) {
        return $this->redirect(['index']);
    }

    return $this->render('create', [
        'model' => $model,
    ]);
}

public function actionUpdate($id)
{
    $model = Todo::findOne($id);

    if ($model === null) {
        throw new \yii\web\NotFoundHttpException('Todo not found.');
    }

    if ($model->load(\Yii::$app->request->post()) && $model->save()) {
        return $this->redirect(['index']);
    }

    return $this->render('create', [
        'model' => $model,
    ]);
}
public function actionDelete($id)
{
    $model = Todo::findOne($id);

    if ($model === null) {
        throw new \yii\web\NotFoundHttpException('Todo not found.');
    }

    $model->delete();

    return $this->redirect(['index']);
}
public function actionComplete($id)
{
    $model = Todo::findOne($id);

    if ($model === null) {
        throw new \yii\web\NotFoundHttpException('Todo not found.');
    }

    $model->is_done = !$model->is_done;
    $model->save(false);

    return $this->redirect(['index']);
}



}
