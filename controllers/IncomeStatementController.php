<?php

namespace app\controllers;

use app\models\Users;
use yii\web\Controller;
use app\models\Branches;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use app\models\IncomeStatement;
use yii\web\NotFoundHttpException;
use app\models\IncomeStatementSearch;

/**
 * IncomeStatementController implements the CRUD actions for IncomeStatement model.
 */
class IncomeStatementController extends Controller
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
     * Lists all IncomeStatement models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new IncomeStatementSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel'  => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single IncomeStatement model.
     * @param int $statement_id Statement ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($statement_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($statement_id),
        ]);
    }

    /**
     * Creates a new IncomeStatement model.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new IncomeStatement();

        // Fetch branches and users for dropdowns
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
        $users = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {

                // Perform calculations before saving
                $this->calculateIncomeStatement($model);

                if ($model->save()) {
                    return $this->redirect(['index']);
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model'    => $model,
            'branches' => $branches,
            'users'    => $users,
        ]);
    }

    /**
     * Updates an existing IncomeStatement model.
     * @param int $statement_id Statement ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($statement_id)
    {
        $model = $this->findModel($statement_id);

        // Fetch branches and users for dropdowns
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
        $users = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');

        if ($this->request->isPost && $model->load($this->request->post())) {

            // Perform calculations before saving
            $this->calculateIncomeStatement($model);

            if ($model->save()) {
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', [
            'model'    => $model,
            'branches' => $branches,
            'users'    => $users,
        ]);
    }

    /**
     * Deletes an existing IncomeStatement model.
     * @param int $statement_id Statement ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($statement_id)
    {
        $this->findModel($statement_id)->delete();
        return $this->redirect(['index']);
    }

    /**
     * Finds the IncomeStatement model based on its primary key value.
     * @param int $statement_id Statement ID
     * @return IncomeStatement the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($statement_id)
    {
        if (($model = IncomeStatement::findOne(['statement_id' => $statement_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Calculate income statement totals and derived values.
     * @param IncomeStatement $model
     */
    protected function calculateIncomeStatement($model)
    {
        // Total revenue
        $model->total_revenue = 
            ($model->revenue_services ?? 0) +
            ($model->revenue_products ?? 0) +
            ($model->other_income ?? 0);

        // Total expense
        $model->total_expense = 
            ($model->expense_salaries ?? 0) +
            ($model->expense_rent ?? 0) +
            ($model->expense_utilities ?? 0) +
            ($model->expense_marketing ?? 0) +
            ($model->expense_misc ?? 0);

        // Gross profit
        $model->gross_profit = $model->total_revenue - $model->total_expense;

        // Profit margin (%)
        $model->profit_margin = $model->total_revenue != 0 
            ? ($model->gross_profit / $model->total_revenue) * 100 
            : 0;

        // Net income
        $model->net_income = $model->gross_profit;
    }
}
