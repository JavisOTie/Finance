<?php

namespace app\models;

use Yii;
use app\models\Users;
use app\models\Branches;
/**
 * This is the model class for table "cash_flows".
 *
 * @property int $cashflow_id
 * @property int $branch_id
 * @property string|null $currency_code
 * @property string $period_start
 * @property string $period_end
 * @property int $fiscal_year
 * @property int $fiscal_quarter
 * @property float $opening_balance
 * @property float $cash_in
 * @property float $cash_out
 * @property float|null $operating_cash_in
 * @property float|null $operating_cash_out
 * @property float|null $investing_cash_in
 * @property float|null $investing_cash_out
 * @property float|null $financing_cash_in
 * @property float|null $financing_cash_out
 * @property float|null $net_operating_cash
 * @property float|null $net_investing_cash
 * @property float|null $net_financing_cash
 * @property float|null $net_cash
 * @property float $closing_balance
 * @property int|null $prepared_by
 * @property int|null $approved_by
 * @property string|null $status
 * @property string|null $notes
 * @property string $generated_at
 * @property string|null $updated_at
 * @property string|null $approved_at
 *
 * @property Users $approvedBy
 * @property Branches $branch
 * @property Users $preparedBy
 */
class CashFlow extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const STATUS_DRAFT = 'draft';
    const STATUS_REVIEW = 'review';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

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
            [['prepared_by', 'approved_by', 'notes', 'approved_at'], 'default', 'value' => null],
            [['currency_code'], 'default', 'value' => 'USD'],
            [['closing_balance'], 'default', 'value' => 0.00],
            [['status'], 'default', 'value' => 'draft'],
            [['branch_id', 'period_start', 'period_end', 'fiscal_year', 'fiscal_quarter'], 'required'],
            [['branch_id', 'fiscal_year',  'prepared_by', 'approved_by'], 'integer'],
            [['period_start', 'period_end', 'generated_at', 'updated_at', 'approved_at'], 'safe'],
            [['opening_balance', 'cash_in', 'cash_out', 'operating_cash_in', 'operating_cash_out', 'investing_cash_in', 'investing_cash_out', 'financing_cash_in', 'financing_cash_out', 'net_operating_cash', 'net_investing_cash', 'net_financing_cash', 'net_cash', 'closing_balance'], 'number'],
            [['status', 'notes','fiscal_quarter'], 'string'],
            [['currency_code'], 'string', 'max' => 3],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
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
            'cashflow_id' => 'Cashflow ID',
            'branch_id' => 'Branch Name',
            'currency_code' => 'Currency Code',
            'period_start' => 'Period Start',
            'period_end' => 'Period End',
            'fiscal_year' => 'Fiscal Year',
            'fiscal_quarter' => 'Fiscal Quarter',
            'opening_balance' => 'Opening Balance(Ksh)',
            'cash_in' => 'Cash In(Ksh)',
            'cash_out' => 'Cash Out(Ksh)',
            'operating_cash_in' => 'Operating Cash In(Ksh)',
            'operating_cash_out' => 'Operating Cash Out(Ksh)',
            'investing_cash_in' => 'Investing Cash In(Ksh)',
            'investing_cash_out' => 'Investing Cash Out(Ksh)',
            'financing_cash_in' => 'Financing Cash In(Ksh)',
            'financing_cash_out' => 'Financing Cash Out(Ksh)',
            'net_operating_cash' => 'Net Operating Cash(Ksh)',
            'net_investing_cash' => 'Net Investing Cash(Ksh)',
            'net_financing_cash' => 'Net Financing Cash(Ksh)',
            'net_cash' => 'Net Cash(Ksh)',
            'closing_balance' => 'Closing Balance(Ksh)',
            'prepared_by' => 'Prepared By',
            'approved_by' => 'Approved By',
            'status' => 'Status',
            'notes' => 'Notes',
            'generated_at' => 'Generated At',
            'updated_at' => 'Updated At',
            'approved_at' => 'Approved At',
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


    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_DRAFT => 'draft',
            self::STATUS_REVIEW => 'review',
            self::STATUS_APPROVED => 'approved',
            self::STATUS_REJECTED => 'rejected',
        ];
    }

    /**
     * @return string
     */
    public function displayStatus()
    {
        return self::optsStatus()[$this->status];
    }

    /**
     * @return bool
     */
    public function isStatusDraft()
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function setStatusToDraft()
    {
        $this->status = self::STATUS_DRAFT;
    }

    /**
     * @return bool
     */
    public function isStatusReview()
    {
        return $this->status === self::STATUS_REVIEW;
    }

    public function setStatusToReview()
    {
        $this->status = self::STATUS_REVIEW;
    }

    /**
     * @return bool
     */
    public function isStatusApproved()
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function setStatusToApproved()
    {
        $this->status = self::STATUS_APPROVED;
    }

    /**
     * @return bool
     */
    public function isStatusRejected()
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function setStatusToRejected()
    {
        $this->status = self::STATUS_REJECTED;
    }
}
