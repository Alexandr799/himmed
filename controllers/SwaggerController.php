<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;

class SwaggerController extends Controller
{
    public function actionIndex()
    {
        return $this->render('swagger');
    }

    public function actionJson()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        return [
            'openapi' => '3.0.0',
            'info' => [
                'title' => 'Todo List API',
                'version' => '1.0.0',
                'description' => 'RESTful API для управления списком задач',
            ],
            'servers' => [
                [
                    'url' => 'http://localhost:8080',
                    'description' => 'Локальный сервер',
                ],
            ],
            'tags' => [
                [
                    'name' => 'Tasks',
                    'description' => 'Операции с задачами',
                ],
            ],
            'paths' => [
                '/api/tasks' => [
                    'get' => [
                        'tags' => ['Tasks'],
                        'summary' => 'Получить список всех задач',
                        'responses' => [
                            '200' => [
                                'description' => 'Список задач',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'array',
                                            'items' => ['$ref' => '#/components/schemas/Task'],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'post' => [
                        'tags' => ['Tasks'],
                        'summary' => 'Создать новую задачу',
                        'requestBody' => [
                            'required' => true,
                            'content' => [
                                'application/json' => [
                                    'schema' => [
                                        'type' => 'object',
                                        'required' => ['title'],
                                        'properties' => [
                                            'title' => [
                                                'type' => 'string',
                                                'example' => 'Новая задача',
                                            ],
                                            'description' => [
                                                'type' => 'string',
                                                'example' => 'Описание задачи',
                                            ],
                                            'status' => [
                                                'type' => 'string',
                                                'enum' => ['pending', 'in_progress', 'completed'],
                                                'example' => 'pending',
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                        'responses' => [
                            '201' => [
                                'description' => 'Задача создана',
                                'content' => [
                                    'application/json' => [
                                        'schema' => ['$ref' => '#/components/schemas/Task'],
                                    ],
                                ],
                            ],
                            '422' => [
                                'description' => 'Ошибка валидации',
                            ],
                        ],
                    ],
                ],
                '/api/tasks/{id}' => [
                    'get' => [
                        'tags' => ['Tasks'],
                        'summary' => 'Получить информацию о конкретной задаче',
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'required' => true,
                                'schema' => ['type' => 'integer'],
                                'description' => 'ID задачи',
                            ],
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Информация о задаче',
                                'content' => [
                                    'application/json' => [
                                        'schema' => ['$ref' => '#/components/schemas/Task'],
                                    ],
                                ],
                            ],
                            '404' => [
                                'description' => 'Задача не найдена',
                            ],
                        ],
                    ],
                    'put' => [
                        'tags' => ['Tasks'],
                        'summary' => 'Обновить задачу',
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'required' => true,
                                'schema' => ['type' => 'integer'],
                                'description' => 'ID задачи',
                            ],
                        ],
                        'requestBody' => [
                            'required' => true,
                            'content' => [
                                'application/json' => [
                                    'schema' => [
                                        'type' => 'object',
                                        'properties' => [
                                            'title' => [
                                                'type' => 'string',
                                                'example' => 'Обновленная задача',
                                            ],
                                            'description' => [
                                                'type' => 'string',
                                                'example' => 'Обновленное описание',
                                            ],
                                            'status' => [
                                                'type' => 'string',
                                                'enum' => ['pending', 'in_progress', 'completed'],
                                                'example' => 'in_progress',
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Задача обновлена',
                                'content' => [
                                    'application/json' => [
                                        'schema' => ['$ref' => '#/components/schemas/Task'],
                                    ],
                                ],
                            ],
                            '404' => [
                                'description' => 'Задача не найдена',
                            ],
                            '422' => [
                                'description' => 'Ошибка валидации',
                            ],
                        ],
                    ],
                    'delete' => [
                        'tags' => ['Tasks'],
                        'summary' => 'Удалить задачу',
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'required' => true,
                                'schema' => ['type' => 'integer'],
                                'description' => 'ID задачи',
                            ],
                        ],
                        'responses' => [
                            '204' => [
                                'description' => 'Задача удалена',
                            ],
                            '404' => [
                                'description' => 'Задача не найдена',
                            ],
                        ],
                    ],
                ],
                '/api/tasks/{id}/status' => [
                    'patch' => [
                        'tags' => ['Tasks'],
                        'summary' => 'Обновить статус задачи',
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'required' => true,
                                'schema' => ['type' => 'integer'],
                                'description' => 'ID задачи',
                            ],
                        ],
                        'requestBody' => [
                            'required' => true,
                            'content' => [
                                'application/json' => [
                                    'schema' => [
                                        'type' => 'object',
                                        'required' => ['status'],
                                        'properties' => [
                                            'status' => [
                                                'type' => 'string',
                                                'enum' => ['pending', 'in_progress', 'completed'],
                                                'example' => 'completed',
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Статус обновлен',
                                'content' => [
                                    'application/json' => [
                                        'schema' => ['$ref' => '#/components/schemas/Task'],
                                    ],
                                ],
                            ],
                            '404' => [
                                'description' => 'Задача не найдена',
                            ],
                            '422' => [
                                'description' => 'Ошибка валидации',
                            ],
                        ],
                    ],
                ],
            ],
            'components' => [
                'schemas' => [
                    'Task' => [
                        'type' => 'object',
                        'properties' => [
                            'id' => [
                                'type' => 'integer',
                                'example' => 1,
                                'description' => 'ID задачи',
                            ],
                            'title' => [
                                'type' => 'string',
                                'example' => 'Новая задача',
                                'description' => 'Название задачи',
                            ],
                            'description' => [
                                'type' => 'string',
                                'example' => 'Описание задачи',
                                'description' => 'Описание задачи',
                            ],
                            'status' => [
                                'type' => 'string',
                                'enum' => ['pending', 'in_progress', 'completed'],
                                'example' => 'pending',
                                'description' => 'Статус задачи',
                            ],
                            'created_at' => [
                                'type' => 'integer',
                                'example' => 1703318400,
                                'description' => 'Дата создания (timestamp)',
                            ],
                            'updated_at' => [
                                'type' => 'integer',
                                'example' => 1703318400,
                                'description' => 'Дата обновления (timestamp)',
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }
}
