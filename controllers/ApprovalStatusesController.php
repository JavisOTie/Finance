<?php

namespace app\controllers;

use yii\web\Controller;
use yii\filters\VerbFilter;
use app\models\ApprovalStatuses;
use yii\web\NotFoundHttpException;
use app\models\ApprovalStatusesSearch;

/**
 * ApprovalStatusesController implements the CRUD actions for ApprovalStatuses model.
 */
class ApprovalStatusesController extends Controller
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
     * Lists all ApprovalStatuses models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new ApprovalStatusesSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single ApprovalStatuses model.
     * @param int $approval_status_id Approval Status ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($approval_status_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($approval_status_id),
        ]);
    }

    /**
     * Creates a new ApprovalStatuses model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new ApprovalStatuses();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['index']);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing ApprovalStatuses model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $approval_status_id Approval Status ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($approval_status_id)
    {
        $model = $this->findModel($approval_status_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing ApprovalStatuses model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $approval_status_id Approval Status ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($approval_status_id)
    {
        $this->findModel($approval_status_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the ApprovalStatuses model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $approval_status_id Approval Status ID
     * @return ApprovalStatuses the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($approval_status_id)
    {
        if (($model = ApprovalStatuses::findOne(['approval_status_id' => $approval_status_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
