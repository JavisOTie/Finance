<?php

namespace app\controllers;

use yii\web\Controller;
use app\models\TxnTypes;
use yii\filters\VerbFilter;
use app\models\TxnTypesSearch;
use yii\web\NotFoundHttpException;

/**
 * TxnTypesController implements the CRUD actions for TxnTypes model.
 */
class TxnTypesController extends Controller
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
     * Lists all TxnTypes models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new TxnTypesSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TxnTypes model.
     * @param int $txn_type_id Txn Type ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($txn_type_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($txn_type_id),
        ]);
    }

    /**
     * Creates a new TxnTypes model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new TxnTypes();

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
     * Updates an existing TxnTypes model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $txn_type_id Txn Type ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($txn_type_id)
    {
        $model = $this->findModel($txn_type_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing TxnTypes model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $txn_type_id Txn Type ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($txn_type_id)
    {
        $this->findModel($txn_type_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the TxnTypes model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $txn_type_id Txn Type ID
     * @return TxnTypes the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($txn_type_id)
    {
        if (($model = TxnTypes::findOne(['txn_type_id' => $txn_type_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
