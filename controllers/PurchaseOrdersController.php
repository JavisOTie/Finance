<?php

namespace app\controllers;

use app\models\Users;
use app\models\Vendors;
use yii\web\Controller;
use app\models\Branches;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use app\models\PurchaseOrders;
use yii\web\NotFoundHttpException;   // ✅ Added Users
use app\models\PurchaseOrdersSearch;

/**
 * PurchaseOrdersController implements the CRUD actions for PurchaseOrders model.
 */
class PurchaseOrdersController extends Controller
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
     * Lists all PurchaseOrders models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new PurchaseOrdersSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single PurchaseOrders model.
     * @param int $po_id Po ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($po_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($po_id),
        ]);
    }

    /**
     * Creates a new PurchaseOrders model.
     * If creation is successful, the browser will be redirected to the 'index' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new PurchaseOrders();

        // ✅ Fetch data for dropdowns
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
        $vendors  = ArrayHelper::map(Vendors::find()->all(), 'vendor_id', 'vendor_name');
        $users    = ArrayHelper::map(Users::find()->all(), 'user_id', 'username'); // change fields if needed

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
            'vendors' => $vendors,
            'users' => $users,
        ]);
    }

    /**
     * Updates an existing PurchaseOrders model.
     * If update is successful, the browser will be redirected to the 'index' page.
     * @param int $po_id Po ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($po_id)
    {
        $model = $this->findModel($po_id);

        // ✅ Fetch data for dropdowns
        $branches = ArrayHelper::map(Branches::find()->all(), 'branch_id', 'branch_name');
        $vendors  = ArrayHelper::map(Vendors::find()->all(), 'vendor_id', 'vendor_name');
        $users    = ArrayHelper::map(Users::find()->all(), 'user_id', 'username'); // change fields if needed

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
            'branches' => $branches,
            'vendors' => $vendors,
            'users' => $users,
        ]);
    }

    /**
     * Deletes an existing PurchaseOrders model.
     * @param int $po_id Po ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($po_id)
    {
        $this->findModel($po_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the PurchaseOrders model based on its primary key value.
     * @param int $po_id Po ID
     * @return PurchaseOrders the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($po_id)
    {
        if (($model = PurchaseOrders::findOne(['po_id' => $po_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
