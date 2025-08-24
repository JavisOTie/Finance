<?php

namespace app\controllers;

use app\models\Vendors;
use yii\web\Controller;
use app\models\Branches;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use app\models\VendorsSearch;
use yii\web\NotFoundHttpException;

/**
 * VendorsController implements the CRUD actions for Vendors model.
 */
class VendorsController extends Controller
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
     * Lists all Vendors models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new VendorsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Vendors model.
     * @param int $vendor_id Vendor ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($vendor_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($vendor_id),
        ]);
    }

    /**
     * Creates a new Vendors model.
     * If creation is successful, the browser will be redirected to the 'index' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Vendors();

        // Fetch branches using ArrayHelper for dropdown
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');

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
        ]);
    }

    /**
     * Updates an existing Vendors model.
     * If update is successful, the browser will be redirected to the 'index' page.
     * @param int $vendor_id Vendor ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($vendor_id)
    {
        $model = $this->findModel($vendor_id);

        // Fetch branches using ArrayHelper for dropdown
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
            'branches' => $branches,
        ]);
    }

    /**
     * Deletes an existing Vendors model.
     * @param int $vendor_id Vendor ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($vendor_id)
    {
        $this->findModel($vendor_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Vendors model based on its primary key value.
     * @param int $vendor_id Vendor ID
     * @return Vendors the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($vendor_id)
    {
        if (($model = Vendors::findOne(['vendor_id' => $vendor_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
