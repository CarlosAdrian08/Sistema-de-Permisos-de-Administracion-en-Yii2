<?php

namespace backend\controllers;

use Yii;
use common\models\Asignatura;
use backend\models\search\AsignaturaSearch;
use backend\models\search\TemasSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use common\models\Asignacion;
use common\models\Instrumentacion;
use common\models\Temas;

use  common\models\PermisosHelpers;

use common\models\User;
use backend\models\Rol;

/**
 * AsignaturaController implements the CRUD actions for Asignatura model.
 */
class AsignaturaController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        $id_user = Yii::$app->user->identity->getId();
        $nombreRol = User::findOne(['id' => $id_user])->rol->rol_nombre;
        switch ($nombreRol) {
            case 'Capturista':
                return [

                    'access' => [
                        'class' => \yii\filters\AccessControl::className(),
                        'only' => ['index', 'view', 'create', 'update', 'delete'],
                        'rules' => [
                            [
                                'actions' => ['index', 'view', 'create', 'update', 'delete'],
                                'allow' => true,
                                'roles' => ['@'],
                                'matchCallback' => function ($rule, $action) {
                                    return PermisosHelpers::requerirMinimoRol('Capturista', Yii::$app->user->identity->getId())
                                        && PermisosHelpers::requerirEstado('Activo');
                                }
                            ],

                        ],

                    ],

                    'verbs' => [
                        'class' => VerbFilter::className(),
                        'actions' => [
                            'delete' => ['POST'],
                        ],
                    ],
                ];

                break;
            case 'Docente':
                return [
                    'access' => [
                        'class' => \yii\filters\AccessControl::className(),
                        'only' => ['index', 'view', 'create', 'update', 'delete'],
                        'rules' => [
                            [
                                'actions' => ['index', 'view'],
                                'allow' => true,
                                'roles' => ['@'],
                                'matchCallback' => function ($rule, $action) {
                                    return PermisosHelpers::requerirMinimoRol('Docente', Yii::$app->user->identity->getId())
                                        && PermisosHelpers::requerirEstado('Activo');
                                }
                            ],

                        ],

                    ],

                    'verbs' => [
                        'class' => VerbFilter::className(),
                        'actions' => [
                            'delete' => ['POST'],
                        ],
                    ],
                ];

                break;
            case 'Coordinador':
                return [

                    'access' => [
                        'class' => \yii\filters\AccessControl::className(),
                        'only' => ['index', 'view', 'create', 'update', 'delete'],
                        'rules' => [
                            [
                                'actions' => ['index', 'view'],
                                'allow' => true,
                                'roles' => ['@'],
                                'matchCallback' => function ($rule, $action) {
                                    return PermisosHelpers::requerirMinimoRol('Coordinador', Yii::$app->user->identity->getId())
                                        && PermisosHelpers::requerirEstado('Activo');
                                }
                            ],

                        ],

                    ],

                    'verbs' => [
                        'class' => VerbFilter::className(),
                        'actions' => [
                            'delete' => ['POST'],
                        ],
                    ],
                ];

                break;

            case 'Jefe_Carrera':
                return [

                    'access' => [
                        'class' => \yii\filters\AccessControl::className(),
                        'only' => ['index', 'view', 'create', 'update', 'delete'],
                        'rules' => [
                            [
                                'actions' => ['index', 'view', 'create', 'update', 'delete'],
                                'allow' => true,
                                'roles' => ['@'],
                                'matchCallback' => function ($rule, $action) {
                                    return PermisosHelpers::requerirMinimoRol('Jefe_Carrera', Yii::$app->user->identity->getId())
                                        && PermisosHelpers::requerirEstado('Activo');
                                }
                            ],

                        ],

                    ],

                    'verbs' => [
                        'class' => VerbFilter::className(),
                        'actions' => [
                            'delete' => ['POST'],
                        ],
                    ],
                ];

                break;
            case 'Admin':
                return [

                    'access' => [
                        'class' => \yii\filters\AccessControl::className(),
                        'only' => ['index', 'view', 'create', 'update', 'delete'],
                        'rules' => [
                            [
                                'actions' => ['index', 'view', 'create', 'update', 'delete'],
                                'allow' => true,
                                'roles' => ['@'],
                                'matchCallback' => function ($rule, $action) {
                                    return PermisosHelpers::requerirMinimoRol('Admin', Yii::$app->user->identity->getId())
                                        && PermisosHelpers::requerirEstado('Activo');
                                }
                            ],

                        ],

                    ],

                    'verbs' => [
                        'class' => VerbFilter::className(),
                        'actions' => [
                            'delete' => ['POST'],
                        ],
                    ],
                ];

                break;
            case 'SuperUsuario':
                return [

                    'access' => [
                        'class' => \yii\filters\AccessControl::className(),
                        'only' => ['index', 'view', 'create', 'update', 'delete'],
                        'rules' => [
                            [
                                'actions' => ['index', 'view', 'create', 'update', 'delete'],
                                'allow' => true,
                                'roles' => ['@'],
                                'matchCallback' => function ($rule, $action) {
                                    return PermisosHelpers::requerirMinimoRol('SuperUsuario', Yii::$app->user->identity->getId())
                                        && PermisosHelpers::requerirEstado('Activo');
                                }
                            ],

                        ],

                    ],

                    'verbs' => [
                        'class' => VerbFilter::className(),
                        'actions' => [
                            'delete' => ['POST'],
                        ],
                    ],
                ];

                break;
            default:
                # code...
                break;
        }
    }

    /**
     * Lists all Asignatura models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new AsignaturaSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Asignatura model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $searchModel = new TemasSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $id);
        return $this->render('view', [
            'model' => $this->findModel($id),
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Creates a new Asignatura model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Asignatura();
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id_asignatura]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing Asignatura model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id_asignatura]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing Asignatura model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $tem = $model->temas;
        $ins = $model->instrumentacions;
        $asig = $model->asignacions;
        $t = count($tem);
        $i = count($ins);
        $a = count($asig);

        if ($t > 0 || $i > 0 || $a > 0) {
            return $this->redirect([
                'asignatura/index',
                'errorBd' => true,
                'class' => 'Asignatura'
            ]);
        } else {
            $this->findModel($id)->delete();
            return $this->redirect(['index']);
        }
    }

    /**
     * Finds the Asignatura model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Asignatura the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Asignatura::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    public function actionList($id)
    {
        $materias = Asignatura::find()->where(['id_plan' => $id])->all();
        $materiasSize = Asignatura::find()->where(['id_plan' => $id])->count();
        if ($materiasSize > 0) {
            echo '<option selected disabled>Selecciona una Asignatura</option>';
            foreach ($materias as $mat) {
                echo "<option value='" . $mat->id_asignatura . "'>" . $mat->nombre . " - " . $mat->clave .  "</option>";
            }
        } else {
            echo "<option> ---- </option>";
        }
    }
}
