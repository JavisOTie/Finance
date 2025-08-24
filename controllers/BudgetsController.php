<?php

namespace app\controllers;

use app\models\Budgets;
use yii\web\Controller;
use app\models\Branches;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use app\models\BudgetsSearch;
use app\models\ExpenseCategories;
use yii\web\NotFoundHttpException;

/**
 * BudgetsController implements the CRUD actions for Budgets model.
 */
class BudgetsController extends Controller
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
     * Lists all Budgets models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new BudgetsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel'   => $searchModel,
            'dataProvider'  => $dataProvider,
        ]);
    }

    /**
     * Displays a single Budgets model.
     * @param int $budget_id Budget ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($budget_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($budget_id),
        ]);
    }

    /**
     * Creates a new Budgets model.
     * If creation is successful, the browser will be redirected to the 'index' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Budgets();

        // fetch dropdown data
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
        $categories = ArrayHelper::map(ExpenseCategories::find()->all(), 'category_id', 'category_name');

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['index']);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model'      => $model,
            'branches'   => $branches,
            'categories' => $categories,
        ]);
    }

    /**
     * Updates an existing Budgets model.
     * If update is successful, the browser will be redirected to the 'index' page.
     * @param int $budget_id Budget ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($budget_id)
    {
        $model = $this->findModel($budget_id);

        // fetch dropdown data
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
        $categories = ArrayHelper::map(ExpenseCategories::find()->all(), 'category_id', 'category_name');

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model'      => $model,
            'branches'   => $branches,
            'categories' => $categories,
        ]);
    }

    /**
     * Deletes an existing Budgets model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $budget_id Budget ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($budget_id)
    {
        $this->findModel($budget_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Budgets model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $budget_id Budget ID
     * @return Budgets the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($budget_id)
    {
        if (($model = Budgets::findOne(['budget_id' => $budget_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
