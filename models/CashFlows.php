<?php

namespace app\models;

use Yii;
use app\models\Branches;
/**
 * This is the model class for table "cash_flows".
 *
 * @property int $cashflow_id
 * @property int $branch_id
 * @property string $period_start
 * @property string $period_end
 * @property float $cash_in
 * @property float $cash_out
 * @property float $net_cash
 * @property string $generated_at
 *
 * @property Branches $branch
 */
class CashFlows extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cash_flows';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['branch_id', 'period_start', 'period_end', 'cash_in', 'cash_out', 'net_cash'], 'required'],
            [['branch_id'], 'integer'],
            [['period_start', 'period_end', 'generated_at'], 'safe'],
            [['cash_in', 'cash_out', 'net_cash'], 'number'],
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
            'cashflow_id' => 'Cashflow ID',
            'branch_id' => 'Branch Name',
            'period_start' => 'Period Start',
            'period_end' => 'Period End',
            'cash_in' => 'Cash In(Ksh)',
            'cash_out' => 'Cash Out(Ksh)',
            'net_cash' => 'Net Cash(Ksh)',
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
