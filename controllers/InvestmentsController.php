<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Branches;
use app\models\Investments;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use app\models\InvestmentsSearch;
use yii\web\NotFoundHttpException;   // ✅ Import Branches model

/**
 * InvestmentsController implements the CRUD actions for Investments model.
 */
class InvestmentsController extends Controller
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
     * Lists all Investments models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new InvestmentsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Investments model.
     * @param int $investment_id Investment ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($investment_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($investment_id),
        ]);
    }

    /**
     * Creates a new Investments model.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Investments();

        // ✅ Fetch branch list
        $branchList = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['index']);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
            'branchList' => $branchList, // ✅ Pass to view
        ]);
    }

    /**
     * Updates an existing Investments model.
     * @param int $investment_id Investment ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($investment_id)
    {
        $model = $this->findModel($investment_id);

        // ✅ Fetch branch list
        $branchList = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
            'branchList' => $branchList, // ✅ Pass to view
        ]);
    }

    /**
     * Deletes an existing Investments model.
     * @param int $investment_id Investment ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($investment_id)
    {
        $this->findModel($investment_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Investments model based on its primary key value.
     * @param int $investment_id Investment ID
     * @return Investments the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($investment_id)
    {
        if (($model = Investments::findOne(['investment_id' => $investment_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
