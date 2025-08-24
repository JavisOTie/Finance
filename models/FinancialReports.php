<?php

namespace app\models;

use Yii;
use app\models\Users;
use app\models\Branches;
/**
 * This is the model class for table "financial_reports".
 *
 * @property int $report_id
 * @property int $branch_id
 * @property string $report_type
 * @property string $period_start
 * @property string $period_end
 * @property int|null $created_by
 * @property string|null $created_at
 *
 * @property Branches $branch
 * @property Users $createdBy
 */
class FinancialReports extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const REPORT_TYPE_INCOME_STATEMENT = 'income_statement';
    const REPORT_TYPE_CASH_FLOW = 'cash_flow';
    const REPORT_TYPE_AUDIT = 'audit';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'financial_reports';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['created_by'], 'default', 'value' => null],
            [['branch_id', 'report_type', 'period_start', 'period_end'], 'required'],
            [['branch_id', 'created_by'], 'integer'],
            [['report_type'], 'string'],
            [['period_start', 'period_end', 'created_at'], 'safe'],
            ['report_type', 'in', 'range' => array_keys(self::optsReportType())],
            [['branch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Branches::class, 'targetAttribute' => ['branch_id' => 'branch_id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['created_by' => 'user_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'report_id' => 'Report ID',
            'branch_id' => 'Branch Name',
            'report_type' => 'Report Type',
            'period_start' => 'Period Start',
            'period_end' => 'Period End',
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
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(Users::class, ['user_id' => 'created_by']);
    }


    /**
     * column report_type ENUM value labels
     * @return string[]
     */
    public static function optsReportType()
    {
        return [
            self::REPORT_TYPE_INCOME_STATEMENT => 'income_statement',
            self::REPORT_TYPE_CASH_FLOW => 'cash_flow',
            self::REPORT_TYPE_AUDIT => 'audit',
        ];
    }

    /**
     * @return string
     */
    public function displayReportType()
    {
        return self::optsReportType()[$this->report_type];
    }

    /**
     * @return bool
     */
    public function isReportTypeIncomestatement()
    {
        return $this->report_type === self::REPORT_TYPE_INCOME_STATEMENT;
    }

    public function setReportTypeToIncomestatement()
    {
        $this->report_type = self::REPORT_TYPE_INCOME_STATEMENT;
    }

    /**
     * @return bool
     */
    public function isReportTypeCashflow()
    {
        return $this->report_type === self::REPORT_TYPE_CASH_FLOW;
    }

    public function setReportTypeToCashflow()
    {
        $this->report_type = self::REPORT_TYPE_CASH_FLOW;
    }

    /**
     * @return bool
     */
    public function isReportTypeAudit()
    {
        return $this->report_type === self::REPORT_TYPE_AUDIT;
    }

    public function setReportTypeToAudit()
    {
        $this->report_type = self::REPORT_TYPE_AUDIT;
    }
}
