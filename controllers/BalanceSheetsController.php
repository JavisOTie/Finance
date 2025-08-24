<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Branches;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use app\models\BalanceSheets;
use yii\web\NotFoundHttpException;
use app\models\BalanceSheetsSearch;

/**
 * BalanceSheetsController implements the CRUD actions for BalanceSheets model.
 */
class BalanceSheetsController extends Controller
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
     * Lists all BalanceSheets models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new BalanceSheetsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel'   => $searchModel,
            'dataProvider'  => $dataProvider,
        ]);
    }

    /**
     * Displays a single BalanceSheets model.
     * @param int $sheet_id Sheet ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($sheet_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($sheet_id),
        ]);
    }

    /**
     * Creates a new BalanceSheets model.
     * If creation is successful, the browser will be redirected to the 'index' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new BalanceSheets();

        // fetch branches for dropdown
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                Yii::$app->session->setFlash('success', 'Balance Sheet created successfully.');
                return $this->redirect(['index']);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model'    => $model,
            'branches' => $branches,
        ]);
    }

    /**
     * Updates an existing BalanceSheets model.
     * If update is successful, the browser will be redirected to the 'index' page.
     * @param int $sheet_id Sheet ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($sheet_id)
    {
        $model = $this->findModel($sheet_id);

        // fetch branches for dropdown
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Balance Sheet updated successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model'    => $model,
            'branches' => $branches,
        ]);
    }

    /**
     * Deletes an existing BalanceSheets model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $sheet_id Sheet ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($sheet_id)
    {
        $this->findModel($sheet_id)->delete();
        Yii::$app->session->setFlash('info', 'Balance Sheet deleted.');

        return $this->redirect(['index']);
    }

    /**
     * Finds the BalanceSheets model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $sheet_id Sheet ID
     * @return BalanceSheets the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($sheet_id)
    {
        if (($model = BalanceSheets::findOne(['sheet_id' => $sheet_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
