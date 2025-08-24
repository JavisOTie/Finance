<?php

namespace app\controllers;

use yii\web\Controller;
use yii\filters\VerbFilter;
use app\models\ExpenseApprovals;
use yii\web\NotFoundHttpException;
use app\models\ExpenseApprovalsSearch;

/**
 * ExpenseApprovalsController implements the CRUD actions for ExpenseApprovals model.
 */
class ExpenseApprovalsController extends Controller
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
     * Lists all ExpenseApprovals models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new ExpenseApprovalsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single ExpenseApprovals model.
     * @param int $approval_id Approval ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($approval_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($approval_id),
        ]);
    }

    /**
     * Creates a new ExpenseApprovals model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new ExpenseApprovals();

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
     * Updates an existing ExpenseApprovals model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $approval_id Approval ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($approval_id)
    {
        $model = $this->findModel($approval_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing ExpenseApprovals model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $approval_id Approval ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($approval_id)
    {
        $this->findModel($approval_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the ExpenseApprovals model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $approval_id Approval ID
     * @return ExpenseApprovals the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($approval_id)
    {
        if (($model = ExpenseApprovals::findOne(['approval_id' => $approval_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
