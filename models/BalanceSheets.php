<?php

namespace app\models;

use Yii;
use app\models\Branches;
/**
 * This is the model class for table "balance_sheets".
 *
 * @property int $sheet_id
 * @property int $branch_id
 * @property string $report_date
 * @property float|null $total_assets
 * @property float|null $total_liabilities
 * @property float|null $total_equity
 * @property string|null $created_at
 *
 * @property Branches $branch
 */
class BalanceSheets extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'balance_sheets';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['total_equity'], 'default', 'value' => null],
            [['total_liabilities'], 'default', 'value' => 0.00],
            [['branch_id', 'report_date'], 'required'],
            [['branch_id'], 'integer'],
            [['report_date', 'created_at'], 'safe'],
            [['total_assets', 'total_liabilities', 'total_equity'], 'number'],
            [['branch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Branches::class, 'targetAttribute' => ['branch_id' => 'branch_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'sheet_id' => 'Sheet ID',
            'branch_id' => 'Branch Name',
            'report_date' => 'Report Date',
            'total_assets' => 'Total Assets(Ksh)',
            'total_liabilities' => 'Total Liabilities(Ksh)',
            'total_equity' => 'Total Equity',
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
