<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "investments".
 *
 * @property int $investment_id
 * @property int $branch_id
 * @property string $investment_type
 * @property float $amount
 * @property string $start_date
 * @property string|null $maturity_date
 * @property string $status
 * @property string $created_at
 *
 * @property Branches $branch
 */
class Investments extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'investments';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['maturity_date'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 'Active'],
            [['branch_id', 'investment_type', 'amount', 'start_date'], 'required'],
            [['branch_id'], 'integer'],
            [['amount'], 'number'],
            [['start_date', 'maturity_date', 'created_at'], 'safe'],
            [['investment_type'], 'string', 'max' => 80],
            [['status'], 'string', 'max' => 20],
            [['branch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Branches::class, 'targetAttribute' => ['branch_id' => 'branch_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'investment_id' => 'Investment ID',
            'branch_id' => 'Branch ID',
            'investment_type' => 'Investment Type',
            'amount' => 'Amount',
            'start_date' => 'Start Date',
            'maturity_date' => 'Maturity Date',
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

}
