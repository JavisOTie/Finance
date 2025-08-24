<?php

namespace app\models;

use Yii;
use app\models\Budgets;
use app\models\Expenses;

/**
 * This is the model class for table "expense_categories".
 *
 * @property int $category_id
 * @property string $category_name
 *
 * @property Budgets[] $budgets
 * @property Expenses[] $expenses
 */
class ExpenseCategories extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'expense_categories';
        
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['category_name'], 'required'],
            [['category_name'], 'string', 'max' => 100],
            [['category_name'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'category_id' => 'Category ID',
            'category_name' => 'Category Name',
        ];
    }

    /**
     * Gets query for [[Budgets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBudgets()
    {
        return $this->hasMany(Budgets::class, ['category_id' => 'category_id']);
    }

    /**
     * Gets query for [[Expenses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExpenses()
    {
        return $this->hasMany(Expenses::class, ['category_id' => 'category_id']);
    }

}
