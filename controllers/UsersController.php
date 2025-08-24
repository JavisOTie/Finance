<?php

namespace app\controllers;

use app\models\Roles;
use app\models\Users;
use yii\web\Response;
use yii\web\Controller;
use app\models\Branches;
use app\models\UsersSearch;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

/**
 * UsersController implements the CRUD actions for Users model.
 */
class UsersController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Users models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new UsersSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Users model.
     * @param int $user_id User ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($user_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($user_id),
        ]);
    }

    /**
     * Creates a new Users model.
     * If creation is successful, the browser will be redirected to the 'index' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Users();

        // Fetch Branches and Roles data using ArrayHelper
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
        $roles = ArrayHelper::map(Roles::find()->all(), 'role_id', 'role_name');

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['index']);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
            'branches' => $branches,
            'roles' => $roles,
        ]);
    }

    /**
     * Updates an existing Users model.
     * If update is successful, the browser will be redirected to the 'index' page.
     * @param int $user_id User ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($user_id)
    {
        $model = $this->findModel($user_id);

        // Fetch Branches and Roles data using ArrayHelper
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
        $roles = ArrayHelper::map(Roles::find()->all(), 'role_id', 'role_name');

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
            'branches' => $branches,
            'roles' => $roles,
        ]);
    }

    /**
     * Deletes an existing Users model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $user_id User ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($user_id)
    {
        $this->findModel($user_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Exports Users data into CSV/Excel/PDF formats.
     * @return \yii\web\Response
     */
    public function actionExport()
    {
        $searchModel = new UsersSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->pagination = false; // Export all records

        \Yii::$app->response->format = Response::FORMAT_RAW;

        $columns = [
            'user_id',
            'username',
            'email',
            [
                'attribute' => 'role_id',
                'value' => function ($model) {
                    return $model->role ? $model->role->role_name : '';
                }
            ],
            [
                'attribute' => 'branch_id',
                'value' => function ($model) {
                    return $model->branch ? $model->branch->branch_name : '';
                }
            ],
            'status',
            'created_at',
            'updated_at',
        ];

        // Use Kartik ExportMenu
        return \kartik\export\ExportMenu::widget([
            'dataProvider' => $dataProvider,
            'columns' => $columns,
            'exportConfig' => [
                \kartik\export\ExportMenu::FORMAT_HTML => false,
                \kartik\export\ExportMenu::FORMAT_TEXT => true,
                \kartik\export\ExportMenu::FORMAT_CSV => true,
                \kartik\export\ExportMenu::FORMAT_EXCEL => true,
                \kartik\export\ExportMenu::FORMAT_PDF => true,
            ],
            'filename' => 'Users_Export_' . date('Y-m-d_His'),
            'dropdownOptions' => [
                'label' => 'Export All',
                'class' => 'btn btn-outline-secondary'
            ],
        ]);
    }

    /**
     * Finds the Users model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $user_id User ID
     * @return Users the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($user_id)
    {
        if (($model = Users::findOne(['user_id' => $user_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
