<?php

namespace app\models;

use Yii;
use app\models\Branches;
use app\models\ExpenseCategories;
/**
 * This is the model class for table "budgets".
 *
 * @property int $budget_id
 * @property int $branch_id
 * @property int $category_id
 * @property int $period_year
 * @property int $period_month
 * @property float $amount
 * @property string $created_at
 *
 * @property Branches $branch
 * @property ExpenseCategories $category
 */
class Budgets extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'budgets';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['branch_id', 'category_id', 'period_year', 'period_month', 'amount'], 'required'],
            [['branch_id', 'category_id', 'period_year', 'period_month'], 'integer'],
            [['amount'], 'number'],
            [['created_at'], 'safe'],
            [['branch_id', 'category_id', 'period_year', 'period_month'], 'unique', 'targetAttribute' => ['branch_id', 'category_id', 'period_year', 'period_month']],
            [['branch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Branches::class, 'targetAttribute' => ['branch_id' => 'branch_id']],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => ExpenseCategories::class, 'targetAttribute' => ['category_id' => 'category_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'budget_id' => 'Budget ID',
            'branch_id' => 'Branch Name',
            'category_id' => 'Category ',
            'period_year' => 'Period Year',
            'period_month' => 'Period Month',
            'amount' => 'Amount(Ksh)',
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

}
