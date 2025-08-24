<?php

namespace app\controllers;

use yii\web\Controller;
use app\models\CashFlows;
use yii\filters\VerbFilter;
use app\models\CashFlowsSearch;
use yii\web\NotFoundHttpException;

/**
 * CashFlowsController implements the CRUD actions for CashFlows model.
 */
class CashFlowsController extends Controller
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
     * Lists all CashFlows models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new CashFlowsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single CashFlows model.
     * @param int $cashflow_id Cashflow ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($cashflow_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($cashflow_id),
        ]);
    }

    /**
     * Creates a new CashFlows model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new CashFlows();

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
     * Updates an existing CashFlows model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $cashflow_id Cashflow ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($cashflow_id)
    {
        $model = $this->findModel($cashflow_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing CashFlows model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $cashflow_id Cashflow ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($cashflow_id)
    {
        $this->findModel($cashflow_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the CashFlows model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $cashflow_id Cashflow ID
     * @return CashFlows the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($cashflow_id)
    {
        if (($model = CashFlows::findOne(['cashflow_id' => $cashflow_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
