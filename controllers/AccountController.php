<?php

namespace app\controllers;

use Yii;
use app\models\Account;
use yii\web\Controller;
use app\models\Branches;
use yii\filters\VerbFilter;
use app\models\AccountTypes;
use yii\helpers\ArrayHelper;
use app\models\AccountSearch;
use yii\web\NotFoundHttpException;

/**
 * AccountController implements the CRUD actions for Account model.
 */
class AccountController extends Controller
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
     * Lists all Account models.
     */
    public function actionIndex()
    {
        $searchModel = new AccountSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Account model.
     */
    public function actionView($account_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($account_id),
        ]);
    }

    /**
     * Creates a new Account model.
     */
    public function actionCreate()
    {
        $model = new Account();

        // Fetch branches and account types for dropdowns
        $branches = Branches::find()->all();
        $branchList = ArrayHelper::map($branches, 'branch_id', 'branch_name');
        $accountTypes = AccountTypes::find()->all();
        $accountTypeList = ArrayHelper::map($accountTypes, 'account_type_id', 'type_name');

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                
                // Default balance to 0 if not set
                $model->balance = $model->balance ?? 0.00;

                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'Account created successfully.');
                    return $this->redirect(['index']);
                } else {
                    Yii::$app->session->setFlash('error', 'Failed to create account.');
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
            'branchList' => $branchList,
            'accountTypeList' => $accountTypeList,
        ]);
    }

    /**
     * Updates an existing Account model.
     */
    public function actionUpdate($account_id)
    {
        $model = $this->findModel($account_id);

        // Fetch branches and account types for dropdowns
        $branches = Branches::find()->all();
        $branchList = ArrayHelper::map($branches, 'branch_id', 'branch_name');
        $accountTypes = AccountTypes::find()->all();
        $accountTypeList = ArrayHelper::map($accountTypes, 'account_type_id', 'type_name');

        if ($this->request->isPost && $model->load($this->request->post())) {
            
            // Validate balance is not negative
            if ($model->balance < 0) {
                Yii::$app->session->setFlash('error', 'Balance cannot be negative.');
            } elseif ($model->save()) {
                Yii::$app->session->setFlash('success', 'Account updated successfully.');
                return $this->redirect(['index']);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to update account.');
            }
        }

        return $this->render('update', [
            'model' => $model,
            'branchList' => $branchList,
            'accountTypeList' => $accountTypeList,
        ]);
    }

    /**
     * Deletes an existing Account model safely.
     */
    public function actionDelete($account_id)
    {
        $model = $this->findModel($account_id);

        // Prevent deletion if account has transactions
        if ($model->getTransactions()->exists()) {
            Yii::$app->session->setFlash('error', 'Cannot delete account. Transactions exist for this account.');
        } else {
            $model->delete();
            Yii::$app->session->setFlash('success', 'Account deleted successfully.');
        }

        return $this->redirect(['index']);
    }

    /**
     * Finds the Account model based on its primary key value.
     */
    protected function findModel($account_id)
    {
        if (($model = Account::findOne(['account_id' => $account_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested account does not exist.');
    }
}
