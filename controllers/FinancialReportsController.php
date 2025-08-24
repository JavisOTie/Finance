<?php

namespace app\controllers;

use app\models\Users;
use yii\web\Controller;
use app\models\Branches;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use app\models\FinancialReports;
use yii\web\NotFoundHttpException;
use app\models\FinancialReportsSearch;

/**
 * FinancialReportsController implements the CRUD actions for FinancialReports model.
 */
class FinancialReportsController extends Controller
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
     * Lists all FinancialReports models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new FinancialReportsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        // Fetch branch and user data for filters or dropdowns
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
        $users = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'branches' => $branches,
            'users' => $users,
        ]);
    }

    /**
     * Displays a single FinancialReports model.
     * @param int $report_id Report ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($report_id)
    {
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
        $users = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');

        return $this->render('view', [
            'model' => $this->findModel($report_id),
            'branches' => $branches,
            'users' => $users,
        ]);
    }

    /**
     * Creates a new FinancialReports model.
     * If creation is successful, the browser will be redirected to the 'index' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new FinancialReports();
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
        $users = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');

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
            'users' => $users,
        ]);
    }

    /**
     * Updates an existing FinancialReports model.
     * If update is successful, the browser will be redirected to the 'index' page.
     * @param int $report_id Report ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($report_id)
    {
        $model = $this->findModel($report_id);
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
        $users = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
            'branches' => $branches,
            'users' => $users,
        ]);
    }

    /**
     * Deletes an existing FinancialReports model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $report_id Report ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($report_id)
    {
        $this->findModel($report_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the FinancialReports model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $report_id Report ID
     * @return FinancialReports the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($report_id)
    {
        if (($model = FinancialReports::findOne(['report_id' => $report_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
