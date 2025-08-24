<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "income_statements".
 *
 * @property int $statement_id
 * @property int $branch_id
 * @property string $period_start
 * @property string $period_end
 * @property float $total_revenue
 * @property float $total_expense
 * @property float $net_income
 * @property string $generated_at
 *
 * @property Branches $branch
 */
class IncomeStatements extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'income_statements';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['branch_id', 'period_start', 'period_end', 'total_revenue', 'total_expense', 'net_income'], 'required'],
            [['branch_id'], 'integer'],
            [['period_start', 'period_end', 'generated_at'], 'safe'],
            [['total_revenue', 'total_expense', 'net_income'], 'number'],
            [['branch_id', 'period_start', 'period_end'], 'unique', 'targetAttribute' => ['branch_id', 'period_start', 'period_end']],
            [['branch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Branches::class, 'targetAttribute' => ['branch_id' => 'branch_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'statement_id' => 'Statement ID',
            'branch_id' => 'Branch ID',
            'period_start' => 'Period Start',
            'period_end' => 'Period End',
            'total_revenue' => 'Total Revenue',
            'total_expense' => 'Total Expense',
            'net_income' => 'Net Income',
            'generated_at' => 'Generated At',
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

}
