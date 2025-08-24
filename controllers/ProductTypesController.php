<?php

namespace app\controllers;

use yii\web\Controller;
use yii\filters\VerbFilter;
use app\models\ProductTypes;
use app\models\ProductTypesSearch;
use yii\web\NotFoundHttpException;

/**
 * ProductTypesController implements the CRUD actions for ProductTypes model.
 */
class ProductTypesController extends Controller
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
     * Lists all ProductTypes models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new ProductTypesSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single ProductTypes model.
     * @param int $product_type_id Product Type ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($product_type_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($product_type_id),
        ]);
    }

    /**
     * Creates a new ProductTypes model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new ProductTypes();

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
     * Updates an existing ProductTypes model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $product_type_id Product Type ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($product_type_id)
    {
        $model = $this->findModel($product_type_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing ProductTypes model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $product_type_id Product Type ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($product_type_id)
    {
        $this->findModel($product_type_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the ProductTypes model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $product_type_id Product Type ID
     * @return ProductTypes the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($product_type_id)
    {
        if (($model = ProductTypes::findOne(['product_type_id' => $product_type_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
