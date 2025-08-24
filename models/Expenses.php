<?php

namespace app\models;

use Yii;
use app\models\Users;
use app\models\Branches;
use app\models\Products;
use app\models\ExpenseReceipts;
use app\models\ExpenseApprovals;
use app\models\ExpenseCategories;
/**
 * This is the model class for table "expenses".
 *
 * @property int $expense_id
 * @property int $branch_id
 * @property int $category_id
 * @property int|null $product_id
 * @property float $amount
 * @property string $expense_date
 * @property string|null $description
 * @property int $created_by
 * @property string $created_at
 *
 * @property Branches $branch
 * @property ExpenseCategories $category
 * @property Users $createdBy
 * @property ExpenseApprovals $expenseApprovals
 * @property ExpenseReceipts[] $expenseReceipts
 * @property Products $product
 */
class Expenses extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'expenses';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['product_id', 'description'], 'default', 'value' => null],
            [['branch_id', 'category_id', 'amount', 'expense_date', 'created_by'], 'required'],
            [['branch_id', 'category_id', 'product_id', 'created_by'], 'integer'],
            [['amount'], 'number'],
            [['expense_date', 'created_at'], 'safe'],
            [['description'], 'string', 'max' => 255],
            [['branch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Branches::class, 'targetAttribute' => ['branch_id' => 'branch_id']],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => ExpenseCategories::class, 'targetAttribute' => ['category_id' => 'category_id']],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Products::class, 'targetAttribute' => ['product_id' => 'product_id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['created_by' => 'user_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'expense_id' => 'Expense ID',
            'branch_id' => 'Branch Name',
            'category_id' => 'Expense Category',
            'product_id' => 'Product Name',
            'amount' => 'Amount(Ksh)',
            'expense_date' => 'Expense Date',
            'description' => 'Description',
            'created_by' => 'Created By',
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
     * Gets query for [[Category]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(ExpenseCategories::class, ['category_id' => 'category_id']);
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(Users::class, ['user_id' => 'created_by']);
    }

    /**
     * Gets query for [[ExpenseApprovals]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExpenseApprovals()
    {
        return $this->hasOne(ExpenseApprovals::class, ['expense_id' => 'expense_id']);
    }

    /**
     * Gets query for [[ExpenseReceipts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExpenseReceipts()
    {
        return $this->hasMany(ExpenseReceipts::class, ['expense_id' => 'expense_id']);
    }

    /**
     * Gets query for [[Product]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Products::class, ['product_id' => 'product_id']);
    }

}
