<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\VerbFilter;
use app\models\TransactionTypes;
use yii\web\NotFoundHttpException;
use app\models\TransactionTypesSearch;

/**
 * TransactionTypesController implements CRUD actions for TransactionTypes model.
 * It supports modern validation and safe deletion logic.
 */
class TransactionTypesController extends Controller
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
                    'class' => VerbFilter::class,
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all TransactionTypes models.
     */
    public function actionIndex()
    {
        $searchModel = new TransactionTypesSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TransactionTypes model.
     */
    public function actionView($transaction_type_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($transaction_type_id),
        ]);
    }

    /**
     * Creates a new TransactionTypes model.
     */
    public function actionCreate()
    {
        $model = new TransactionTypes();

        if ($this->request->isPost && $model->load($this->request->post())) {

            // Ensure type_name is not empty and unique
            $model->transaction_type_name = ucfirst(strtolower(trim($model->transaction_type_name)));

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Transaction type created successfully.');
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
     * Updates an existing TransactionTypes model.
     */
    public function actionUpdate($transaction_type_id)
    {
        $model = $this->findModel($transaction_type_id);

        if ($this->request->isPost && $model->load($this->request->post())) {

            $model->transaction_type_name = ucfirst(strtolower(trim($model->transaction_type_name)));

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Transaction type updated successfully.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing TransactionTypes model safely.
     */
    public function actionDelete($transaction_type_id)
    {
        $model = $this->findModel($transaction_type_id);

        // Prevent deletion if any transactions are linked
        if ($model->getTransactions()->exists()) {
            Yii::$app->session->setFlash('error', 'Cannot delete this transaction type. It is linked to existing transactions.');
        } else {
            $model->delete();
            Yii::$app->session->setFlash('success', 'Transaction type deleted successfully.');
        }

        return $this->redirect(['index']);
    }

    /**
     * Finds the TransactionTypes model based on its primary key value.
     */
    protected function findModel($transaction_type_id)
    {
        if (($model = TransactionTypes::findOne(['transaction_type_id' => $transaction_type_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested transaction type does not exist.');
    }
}
