<?php

namespace app\models;

use Yii;
use app\models\Branches;
use app\models\Customers;
/**
 * This is the model class for table "loans".
 *
 * @property int $loan_id
 * @property int $branch_id
 * @property int|null $customer_id
 * @property string $borrower_name
 * @property float $loan_amount
 * @property float $interest_rate
 * @property string $start_date
 * @property string $due_date
 * @property string $status
 * @property string $created_at
 *
 * @property Branches $branch
 * @property Customers $customer
 */
class Loans extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'loans';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['customer_id'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 'Active'],
            [['branch_id', 'borrower_name', 'loan_amount', 'interest_rate', 'start_date', 'due_date'], 'required'],
            [['branch_id', 'customer_id'], 'integer'],
            [['loan_amount', 'interest_rate'], 'number'],
            [['start_date', 'due_date', 'created_at'], 'safe'],
            [['borrower_name'], 'string', 'max' => 150],
            [['status'], 'string', 'max' => 20],
            [['branch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Branches::class, 'targetAttribute' => ['branch_id' => 'branch_id']],
            [['customer_id'], 'exist', 'skipOnError' => true, 'targetClass' => Customers::class, 'targetAttribute' => ['customer_id' => 'customer_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'loan_id' => 'Loan ID',
            'branch_id' => 'Branch Name',
            'customer_id' => 'Customer Name',
            'borrower_name' => 'Borrower Name',
            'loan_amount' => 'Loan Amount(Ksh)',
            'interest_rate' => 'Interest Rate(%)',
            'start_date' => 'Start Date',
            'due_date' => 'Due Date',
            'status' => 'Status',
            'created_at' => 'Created At',
        ];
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
     * Gets query for [[Customer]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCustomer()
    {
        return $this->hasOne(Customers::class, ['customer_id' => 'customer_id']);
    }

}
