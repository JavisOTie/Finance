<?php

namespace app\controllers;

use yii\web\Controller;
use yii\filters\VerbFilter;
use app\models\JournalLines;
use app\models\JournalLinesSearch;
use yii\web\NotFoundHttpException;

/**
 * JournalLinesController implements the CRUD actions for JournalLines model.
 */
class JournalLinesController extends Controller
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
     * Lists all JournalLines models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new JournalLinesSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single JournalLines model.
     * @param int $line_id Line ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($line_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($line_id),
        ]);
    }

    /**
     * Creates a new JournalLines model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new JournalLines();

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
     * Updates an existing JournalLines model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $line_id Line ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($line_id)
    {
        $model = $this->findModel($line_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing JournalLines model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $line_id Line ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($line_id)
    {
        $this->findModel($line_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the JournalLines model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $line_id Line ID
     * @return JournalLines the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($line_id)
    {
        if (($model = JournalLines::findOne(['line_id' => $line_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
