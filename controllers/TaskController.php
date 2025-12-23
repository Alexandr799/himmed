<?php

namespace app\controllers;

use app\models\Task;
use Yii;
use yii\rest\ActiveController;
use yii\web\Response;

/**
 * REST контроллер для управления задачами
 */
class TaskController extends ActiveController
{
    public $modelClass = 'app\models\Task';

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        
        // Устанавливаем только JSON формат, отключаем XML
        $behaviors['contentNegotiator']['formats'] = [
            'application/json' => Response::FORMAT_JSON,
        ];
        
        return $behaviors;
    }

    /**
     * Обновление статуса задачи
     * PATCH /api/tasks/{id}/status
     */
    public function actionUpdateStatus($id)
    {
        $model = $this->findModel($id);
        $model->load(Yii::$app->request->getBodyParams(), '');
        
        if ($model->save()) {
            Yii::$app->response->statusCode = 200;
            return $model;
        }
        
        Yii::$app->response->statusCode = 422;
        return $model;
    }
}

