<?php

namespace app\models;

use Yii;
use app\models\Users;
use app\models\Account;
use app\models\TransactionTypes;
/**
 * This is the model class for table "transactions".
 *
 * @property int $transaction_id
 * @property int $account_id
 * @property int|null $user_id
 * @property int $transaction_type_id
 * @property float $amount
 * @property string|null $description
 * @property string|null $created_at
 *
 * @property Accounts $account
 * @property TransactionTypes $transactionType
 * @property Users $user
 */
class Transactions extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transactions';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'description'], 'default', 'value' => null],
            [['account_id', 'transaction_type_id', 'amount'], 'required'],
            [['account_id', 'user_id', 'transaction_type_id'], 'integer'],
            [['amount'], 'number'],
            [['created_at'], 'safe'],
            [['description'], 'string', 'max' => 255],
            [['account_id'], 'exist', 'skipOnError' => true, 'targetClass' => Account::class, 'targetAttribute' => ['account_id' => 'account_id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'user_id']],
            [['transaction_type_id'], 'exist', 'skipOnError' => true, 'targetClass' => TransactionTypes::class, 'targetAttribute' => ['transaction_type_id' => 'transaction_type_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'transaction_id' => 'Transaction ID',
            'account_id' => 'Account ',
            'user_id' => 'Username',
            'transaction_type_id' => 'Transaction Type ',
            'amount' => 'Amount(Ksh)',
            'description' => 'Description',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[Account]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAccount()
    {
        return $this->hasOne(Account::class, ['account_id' => 'account_id']);
    }

    /**
     * Gets query for [[TransactionType]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactionType()
    {
        return $this->hasOne(TransactionTypes::class, ['transaction_type_id' => 'transaction_type_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['user_id' => 'user_id']);
    }

}
