<?php

namespace app\controllers;

use Yii;
use app\models\Users;
use yii\web\Controller;
use app\models\Branches;
use app\models\AuditLogs;

use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use app\models\AuditLogsSearch;
use yii\web\NotFoundHttpException;

/**
 * AuditLogsController implements the CRUD actions for AuditLogs model.
 */
class AuditLogsController extends Controller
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
     * Lists all AuditLogs models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new AuditLogsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        // ✅ Fetch users and branches for filter/display
        $users    = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'users'    => $users,
            'branches' => $branches,
        ]);
    }

    /**
     * Displays a single AuditLogs model.
     * @param int $log_id Log ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($log_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($log_id),
        ]);
    }

    /**
     * Creates a new AuditLogs model.
     * If creation is successful, the browser will be redirected to the 'index' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new AuditLogs();

        // ✅ Fetch users and branches for dropdowns
        $users    = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                Yii::$app->session->setFlash('success', 'Audit log created successfully.');
                return $this->redirect(['index']);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model'    => $model,
            'users'    => $users,
            'branches' => $branches,
        ]);
    }

    /**
     * Updates an existing AuditLogs model.
     * If update is successful, the browser will be redirected to the 'index' page.
     * @param int $log_id Log ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($log_id)
    {
        $model = $this->findModel($log_id);

        // ✅ Fetch users and branches for dropdowns
        $users    = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Audit log updated successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model'    => $model,
            'users'    => $users,
            'branches' => $branches,
        ]);
    }

    /**
     * Deletes an existing AuditLogs model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $log_id Log ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($log_id)
    {
        $this->findModel($log_id)->delete();
        Yii::$app->session->setFlash('success', 'Audit log deleted successfully.');

        return $this->redirect(['index']);
    }

    /**
     * Finds the AuditLogs model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $log_id Log ID
     * @return AuditLogs the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($log_id)
    {
        if (($model = AuditLogs::findOne(['log_id' => $log_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested audit log does not exist.');
    }
}
