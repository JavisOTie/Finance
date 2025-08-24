<?php

namespace app\controllers;

use Yii;
use app\models\Users;
use app\models\Account;
use yii\web\Controller;
use yii\filters\VerbFilter;
use app\models\Transactions;
use yii\helpers\ArrayHelper;
use app\models\TransactionTypes;
use app\models\TransactionsSearch;
use yii\web\NotFoundHttpException;

/**
 * TransactionsController implements CRUD actions for Transactions model
 * with related Users, Accounts, and Transaction Types.
 * Automatically updates Account balance on transaction create/update.
 */
class TransactionsController extends Controller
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
     * Lists all Transactions models.
     */
    public function actionIndex()
    {
        $searchModel = new TransactionsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Transactions model.
     */
    public function actionView($transaction_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($transaction_id),
        ]);
    }

    /**
     * Creates a new Transactions model and adjusts account balance.
     */
    public function actionCreate()
    {
        $model = new Transactions();

        // Fetch related data
        $users = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');
        $accounts = ArrayHelper::map(Account::find()->all(), 'account_id', 'account_name');
        $transactionTypes = ArrayHelper::map(TransactionTypes::find()->all(), 'transaction_type_id', 'transaction_type_name');

        if ($this->request->isPost && $model->load($this->request->post())) {

            $account = Account::findOne($model->account_id);
            $transactionType = TransactionTypes::findOne($model->transaction_type_id);

            if (!$account || !$transactionType) {
                Yii::$app->session->setFlash('error', 'Invalid account or transaction type selected.');
                return $this->refresh();
            }

            // Handle Debit transaction
            if (strtolower($transactionType->transaction_type_name) === 'debit') {
                if ($model->amount > $account->balance) {
                    Yii::$app->session->setFlash('error', 'Insufficient balance for this transaction.');
                    return $this->refresh();
                }
                $account->balance -= $model->amount;
            }

            // Handle Credit transaction
            if (strtolower($transactionType->transaction_type_name) === 'credit') {
                $account->balance += $model->amount;
            }

            // Save transaction and update account balance
            if ($model->save() && $account->save(false)) {
                return $this->redirect(['index']);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
            'users' => $users,
            'accounts' => $accounts,
            'transactionTypes' => $transactionTypes,
        ]);
    }

    /**
     * Updates an existing Transactions model and adjusts account balance.
     */
    public function actionUpdate($transaction_id)
    {
        $model = $this->findModel($transaction_id);

        $users = ArrayHelper::map(Users::find()->all(), 'user_id', 'username');
        $accounts = ArrayHelper::map(Account::find()->all(), 'account_id', 'account_name');
        $transactionTypes = ArrayHelper::map(TransactionTypes::find()->all(), 'transaction_type_id', 'transaction_type_name');

        // Store original values to revert balance
        $originalAmount = $model->amount;
        $originalType = $model->transaction_type_id;
        $originalAccountId = $model->account_id;

        if ($this->request->isPost && $model->load($this->request->post())) {

            $account = Account::findOne($model->account_id);
            $transactionType = TransactionTypes::findOne($model->transaction_type_id);
            $originalAccount = Account::findOne($originalAccountId);
            $originalTransactionType = TransactionTypes::findOne($originalType);

            if (!$account || !$transactionType || !$originalAccount || !$originalTransactionType) {
                Yii::$app->session->setFlash('error', 'Invalid account or transaction type.');
                return $this->refresh();
            }

            // Revert original transaction
            if (strtolower($originalTransactionType->transaction_type_name) === 'debit') {
                $originalAccount->balance += $originalAmount;
            }
            if (strtolower($originalTransactionType->transaction_type_name) === 'credit') {
                $originalAccount->balance -= $originalAmount;
            }
            $originalAccount->save(false);

            // Apply new transaction
            if (strtolower($transactionType->transaction_type_name) === 'debit') {
                if ($model->amount > $account->balance) {
                    Yii::$app->session->setFlash('error', 'Insufficient balance for this transaction.');
                    return $this->refresh();
                }
                $account->balance -= $model->amount;
            }
            if (strtolower($transactionType->transaction_type_name) === 'credit') {
                $account->balance += $model->amount;
            }

            if ($model->save() && $account->save(false)) {
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'users' => $users,
            'accounts' => $accounts,
            'transactionTypes' => $transactionTypes,
        ]);
    }

    /**
     * Deletes an existing Transactions model and reverts account balance.
     */
    public function actionDelete($transaction_id)
    {
        $model = $this->findModel($transaction_id);
        $account = Account::findOne($model->account_id);
        $transactionType = TransactionTypes::findOne($model->transaction_type_id);

        if ($account && $transactionType) {
            if (strtolower($transactionType->transaction_type_name) === 'debit') {
                $account->balance += $model->amount;
            }
            if (strtolower($transactionType->transaction_type_name) === 'credit') {
                $account->balance -= $model->amount;
            }
            $account->save(false);
        }

        $model->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Transactions model based on its primary key value.
     */
    protected function findModel($transaction_id)
    {
        if (($model = Transactions::findOne(['transaction_id' => $transaction_id])) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
