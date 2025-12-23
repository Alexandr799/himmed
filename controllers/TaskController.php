<?php

namespace app\controllers;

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
     * Ключ кэша для списка задач
     */
    const CACHE_KEY_TASKS_LIST = 'tasks_list';
    
    /**
     * Время жизни кэша (5 минут)
     */
    const CACHE_DURATION = 300;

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
        
        // Отключаем PUT метод (update)
        $behaviors['verbFilter']['actions'] = [
            'index' => ['GET', 'HEAD'],
            'view' => ['GET', 'HEAD'],
            'create' => ['POST'],
            'update' => [], // Отключаем PUT метод
            'update-status' => ['PATCH'],
            'delete' => ['DELETE'],
        ];
        
        return $behaviors;
    }

    /**
     * Получение списка всех задач с кэшированием
     */
    public function actionIndex()
    {
        $cache = Yii::$app->cache;
        $cacheKey = self::CACHE_KEY_TASKS_LIST;
        
        // Пытаемся получить данные из кэша
        $data = $cache->get($cacheKey);
        
        if ($data === false) {
            // Если данных нет в кэше, получаем из БД
            $data = parent::actionIndex();
            // Сохраняем в кэш на 5 минут
            $cache->set($cacheKey, $data, self::CACHE_DURATION);
        }
        
        return $data;
    }

    /**
     * Создание новой задачи с очисткой кэша
     */
    public function actionCreate()
    {
        $result = parent::actionCreate();
        
        // Очищаем кэш списка задач
        $this->clearTasksCache();
        
        return $result;
    }

    /**
     * Обновление статуса задачи с очисткой кэша
     * PATCH /api/tasks/{id}/status
     */
    public function actionUpdateStatus($id)
    {
        $model = $this->modelClass::findOne($id);
        
        if (!$model) {
            throw new \yii\web\NotFoundHttpException("Задача не найдена.");
        }
        
        $model->load(Yii::$app->request->getBodyParams(), '');
        
        if ($model->save()) {
            // Очищаем кэш списка задач
            $this->clearTasksCache();
            
            Yii::$app->response->statusCode = 200;
            return $model;
        }
        
        Yii::$app->response->statusCode = 422;
        return $model;
    }

    /**
     * Удаление задачи с очисткой кэша
     */
    public function actionDelete($id)
    {
        $result = parent::actionDelete($id);
        
        // Очищаем кэш списка задач
        $this->clearTasksCache();
        
        return $result;
    }

    /**
     * Очистка кэша списка задач
     */
    protected function clearTasksCache()
    {
        Yii::$app->cache->delete(self::CACHE_KEY_TASKS_LIST);
    }
}
