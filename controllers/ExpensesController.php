<?php

namespace app\controllers;

use app\models\Users;
use yii\web\Controller;
use app\models\Branches;
use app\models\Expenses;

use app\models\Products;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use app\models\ExpensesSearch;
use app\models\ExpenseCategories;
use yii\web\NotFoundHttpException;

/**
 * ExpensesController implements the CRUD actions for Expenses model.
 */
class ExpensesController extends Controller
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
     * Lists all Expenses models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new ExpensesSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        // Fetch dropdown data
        $branches   = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
        $users      = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');
        $products   = ArrayHelper::map(Products::find()->all(), 'product_id', 'product_name');
        $categories = ArrayHelper::map(ExpenseCategories::find()->all(), 'category_id', 'category_name');

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'branches' => $branches,
            'users' => $users,
            'products' => $products,
            'categories' => $categories,
        ]);
    }

    /**
     * Displays a single Expenses model.
     * @param int $expense_id Expense ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($expense_id)
    {
        $branches   = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
        $users      = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');
        $products   = ArrayHelper::map(Products::find()->all(), 'product_id', 'product_name');
        $categories = ArrayHelper::map(ExpenseCategories::find()->all(), 'category_id', 'category_name');

        return $this->render('view', [
            'model' => $this->findModel($expense_id),
            'branches' => $branches,
            'users' => $users,
            'products' => $products,
            'categories' => $categories,
        ]);
    }

    /**
     * Creates a new Expenses model.
     * If creation is successful, the browser will be redirected to the 'index' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Expenses();

        $branches   = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
        $users      = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');
        $products   = ArrayHelper::map(Products::find()->all(), 'product_id', 'product_name');
        $categories = ArrayHelper::map(ExpenseCategories::find()->all(), 'category_id', 'category_name');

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
            'products' => $products,
            'categories' => $categories,
        ]);
    }

    /**
     * Updates an existing Expenses model.
     * If update is successful, the browser will be redirected to the 'index' page.
     * @param int $expense_id Expense ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($expense_id)
    {
        $model = $this->findModel($expense_id);

        $branches   = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
        $users      = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');
        $products   = ArrayHelper::map(Products::find()->all(), 'product_id', 'product_name');
        $categories = ArrayHelper::map(ExpenseCategories::find()->all(), 'category_id', 'category_name');

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
            'branches' => $branches,
            'users' => $users,
            'products' => $products,
            'categories' => $categories,
        ]);
    }

    /**
     * Deletes an existing Expenses model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $expense_id Expense ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($expense_id)
    {
        $this->findModel($expense_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Expenses model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $expense_id Expense ID
     * @return Expenses the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($expense_id)
    {
        if (($model = Expenses::findOne(['expense_id' => $expense_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
