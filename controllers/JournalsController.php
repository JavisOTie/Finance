<?php

namespace app\controllers;

use yii\web\Controller;
use app\models\Journals;
use yii\filters\VerbFilter;
use app\models\JournalsSearch;
use yii\web\NotFoundHttpException;

/**
 * JournalsController implements the CRUD actions for Journals model.
 */
class JournalsController extends Controller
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
     * Lists all Journals models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new JournalsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Journals model.
     * @param int $journal_id Journal ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($journal_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($journal_id),
        ]);
    }

    /**
     * Creates a new Journals model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Journals();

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
     * Updates an existing Journals model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $journal_id Journal ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($journal_id)
    {
        $model = $this->findModel($journal_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Journals model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $journal_id Journal ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($journal_id)
    {
        $this->findModel($journal_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Journals model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $journal_id Journal ID
     * @return Journals the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($journal_id)
    {
        if (($model = Journals::findOne(['journal_id' => $journal_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
