<?php

namespace app\controllers;

use Yii;
use app\models\Loans;
use yii\web\Controller;
use app\models\Branches;
use app\models\Customers;
use app\models\LoansSearch;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\NotFoundHttpException;

/**
 * LoansController implements the CRUD actions for Loans model.
 */
class LoansController extends Controller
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
     * Lists all Loans models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new LoansSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        // ✅ Fetch branch and customer list for filters
        $branches  = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
        $customers = ArrayHelper::map(Customers::find()->all(), 'customer_id', 'full_name');

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'branches' => $branches,
            'customers' => $customers,
        ]);
    }

    /**
     * Displays a single Loans model.
     * @param int $loan_id Loan ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($loan_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($loan_id),
        ]);
    }

    /**
     * Creates a new Loans model.
     * If creation is successful, the browser will be redirected to the 'index' page.
     * @return string|\yii\web\Response
     */

     public function actionExport()
    {
        $searchModel = new LoansSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        // Export configuration
        return $this->render('export', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
        ]);
    }
    public function actionCreate()
    {
        $model = new Loans();

        // ✅ Fetch branches & customers for dropdowns
        $branches  = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
        $customers = ArrayHelper::map(Customers::find()->all(), 'customer_id', 'full_name');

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
            'customers' => $customers,
        ]);
    }

    /**
     * Updates an existing Loans model.
     * If update is successful, the browser will be redirected to the 'index' page.
     * @param int $loan_id Loan ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($loan_id)
    {
        $model = $this->findModel($loan_id);

        // ✅ Fetch branches & customers for dropdowns
        $branches  = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
        $customers = ArrayHelper::map(Customers::find()->all(), 'customer_id', 'full_name');

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
            'branches' => $branches,
            'customers' => $customers,
        ]);
    }

    /**
     * Deletes an existing Loans model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $loan_id Loan ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($loan_id)
    {
        $this->findModel($loan_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Loans model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $loan_id Loan ID
     * @return Loans the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($loan_id)
    {
        if (($model = Loans::findOne(['loan_id' => $loan_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
