<?php

namespace app\controllers;

use Yii;
use app\models\Users;
use yii\web\Controller;
use app\models\Branches;
use app\models\CashFlow;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use app\models\CashFlowSearch;
use yii\web\NotFoundHttpException;

/**
 * CashFlowController implements the CRUD actions for CashFlow model.
 */
class CashFlowController extends Controller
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
     * Lists all CashFlow models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new CashFlowSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel'  => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single CashFlow model.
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
     * Creates a new CashFlow model.
     * If creation is successful, the browser will be redirected to the 'index' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new CashFlow();

        // Fetch data from Users and Branches for dropdowns
        $users    = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                Yii::$app->session->setFlash('success', 'Cash Flow record created successfully.');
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
     * Updates an existing CashFlow model.
     * If update is successful, the browser will be redirected to the 'index' page.
     * @param int $cashflow_id Cashflow ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($cashflow_id)
    {
        $model = $this->findModel($cashflow_id);

        // Fetch data from Users and Branches for dropdowns
        $users    = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Cash Flow record updated successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model'    => $model,
            'users'    => $users,
            'branches' => $branches,
        ]);
    }

    /**
     * Deletes an existing CashFlow model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $cashflow_id Cashflow ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($cashflow_id)
    {
        $this->findModel($cashflow_id)->delete();
        Yii::$app->session->setFlash('info', 'Cash Flow record deleted.');

        return $this->redirect(['index']);
    }

    /**
     * Finds the CashFlow model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $cashflow_id Cashflow ID
     * @return CashFlow the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($cashflow_id)
    {
        if (($model = CashFlow::findOne(['cashflow_id' => $cashflow_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested Cash Flow record does not exist.');
    }
}
