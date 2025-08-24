<?php

namespace app\models;

use Yii;
use app\models\Users;
use app\models\Branches;
/**
 * This is the model class for table "income_statements".
 *
 * @property int $statement_id
 * @property int $branch_id
 * @property string $period_start
 * @property string $period_end
 * @property float $total_revenue
 * @property float|null $revenue_services
 * @property float|null $revenue_products
 * @property float|null $other_income
 * @property float $total_expense
 * @property float|null $expense_salaries
 * @property float|null $expense_rent
 * @property float|null $expense_utilities
 * @property float|null $expense_marketing
 * @property float|null $expense_misc
 * @property float $gross_profit
 * @property float $profit_margin
 * @property float $net_income
 * @property int|null $prepared_by
 * @property int|null $approved_by
 * @property string|null $approved_at
 * @property string $generated_at
 * @property string|null $notes
 *
 * @property Users $approvedBy
 * @property Branches $branch
 * @property Users $preparedBy
 */
class IncomeStatement extends \yii\db\ActiveRecord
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
            [['prepared_by', 'approved_by', 'approved_at', 'notes'], 'default', 'value' => null],
            [['expense_misc'], 'default', 'value' => 0.00],
            [['branch_id', 'period_start', 'period_end', 'total_revenue', 'total_expense', 'gross_profit', 'profit_margin', 'net_income', 'generated_at'], 'required'],
            [['branch_id', 'prepared_by', 'approved_by'], 'integer'],
            [['period_start', 'period_end', 'approved_at', 'generated_at'], 'safe'],
            [['total_revenue', 'revenue_services', 'revenue_products', 'other_income', 'total_expense', 'expense_salaries', 'expense_rent', 'expense_utilities', 'expense_marketing', 'expense_misc', 'gross_profit', 'profit_margin', 'net_income'], 'number'],
            [['notes'], 'string'],
            [['branch_id', 'period_start', 'period_end'], 'unique', 'targetAttribute' => ['branch_id', 'period_start', 'period_end']],
            [['approved_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['approved_by' => 'user_id']],
            [['branch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Branches::class, 'targetAttribute' => ['branch_id' => 'branch_id']],
            [['prepared_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['prepared_by' => 'user_id']],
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
            'revenue_services' => 'Revenue Services',
            'revenue_products' => 'Revenue Products',
            'other_income' => 'Other Income',
            'total_expense' => 'Total Expense',
            'expense_salaries' => 'Expense Salaries',
            'expense_rent' => 'Expense Rent',
            'expense_utilities' => 'Expense Utilities',
            'expense_marketing' => 'Expense Marketing',
            'expense_misc' => 'Expense Misc',
            'gross_profit' => 'Gross Profit',
            'profit_margin' => 'Profit Margin',
            'net_income' => 'Net Income',
            'prepared_by' => 'Prepared By',
            'approved_by' => 'Approved By',
            'approved_at' => 'Approved At',
            'generated_at' => 'Generated At',
            'notes' => 'Notes',
        ];
    }

    /**
     * Gets query for [[ApprovedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getApprovedBy()
    {
        return $this->hasOne(Users::class, ['user_id' => 'approved_by']);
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
     * Gets query for [[PreparedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPreparedBy()
    {
        return $this->hasOne(Users::class, ['user_id' => 'prepared_by']);
    }

}
