<?php

namespace app\models;

use Yii;
use app\models\Branches;
use app\models\AccountTypes;
use app\models\Transactions;

/**
 * This is the model class for table "account".
 *
 * @property int $account_id
 * @property int $branch_id
 * @property int $account_type_id
 * @property string $account_name
 * @property float|null $balance
 * @property string|null $created_at
 *
 * @property AccountTypes $accountType
 * @property Branches $branch
 * @property Transactions[] $transactions
 */
class Account extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'account';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['balance'], 'default', 'value' => 0.00],
            [['branch_id', 'account_type_id', 'account_name'], 'required'],
            [['branch_id', 'account_type_id'], 'integer'],
            [['balance'], 'number'],
            [['created_at'], 'safe'],
            [['account_name'], 'string', 'max' => 100],
            [['branch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Branches::class, 'targetAttribute' => ['branch_id' => 'branch_id']],
            [['account_type_id'], 'exist', 'skipOnError' => true, 'targetClass' => AccountTypes::class, 'targetAttribute' => ['account_type_id' => 'account_type_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'account_id' => 'Account id',
            'branch_id' => 'Branch Name',
            'account_type_id' => 'Account Type ',
            'account_name' => 'Account Name',
            'balance' => 'Balance(Ksh)',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[AccountType]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAccountType()
    {
        return $this->hasOne(AccountTypes::class, ['account_type_id' => 'account_type_id']);
    }

    /**
     * Gets query for [[Branch]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBranch()
    {
        return $this->hasOne(Branches::class, ['branch_id' => 'branch_id']);
    }

    /**
     * Gets query for [[Transactions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactions()
    {
        return $this->hasMany(Transactions::class, ['account_id' => 'account_id']);
    }

}
