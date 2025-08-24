<?php

namespace app\controllers;

use yii\web\Controller;
use yii\filters\VerbFilter;
use app\models\ExpenseReceipts;
use yii\web\NotFoundHttpException;
use app\models\ExpenseReceiptsSearch;

/**
 * ExpenseReceiptsController implements the CRUD actions for ExpenseReceipts model.
 */
class ExpenseReceiptsController extends Controller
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
     * Lists all ExpenseReceipts models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new ExpenseReceiptsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single ExpenseReceipts model.
     * @param int $receipt_id Receipt ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($receipt_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($receipt_id),
        ]);
    }

    /**
     * Creates a new ExpenseReceipts model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new ExpenseReceipts();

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
     * Updates an existing ExpenseReceipts model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $receipt_id Receipt ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($receipt_id)
    {
        $model = $this->findModel($receipt_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing ExpenseReceipts model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $receipt_id Receipt ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($receipt_id)
    {
        $this->findModel($receipt_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the ExpenseReceipts model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $receipt_id Receipt ID
     * @return ExpenseReceipts the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($receipt_id)
    {
        if (($model = ExpenseReceipts::findOne(['receipt_id' => $receipt_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
