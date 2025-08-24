<?php

namespace app\controllers;

use yii\web\Controller;
use app\models\ReportTypes;
use yii\filters\VerbFilter;
use app\models\ReportTypesSearch;
use yii\web\NotFoundHttpException;

/**
 * ReportTypesController implements the CRUD actions for ReportTypes model.
 */
class ReportTypesController extends Controller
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
     * Lists all ReportTypes models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new ReportTypesSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single ReportTypes model.
     * @param int $report_type_id Report Type ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($report_type_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($report_type_id),
        ]);
    }

    /**
     * Creates a new ReportTypes model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new ReportTypes();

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
     * Updates an existing ReportTypes model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $report_type_id Report Type ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($report_type_id)
    {
        $model = $this->findModel($report_type_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing ReportTypes model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $report_type_id Report Type ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($report_type_id)
    {
        $this->findModel($report_type_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the ReportTypes model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $report_type_id Report Type ID
     * @return ReportTypes the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($report_type_id)
    {
        if (($model = ReportTypes::findOne(['report_type_id' => $report_type_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
