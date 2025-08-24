<?php

namespace app\models;

use Yii;
use app\models\Users;
use app\models\Expenses;
use app\models\ApprovalStatuses;
/**
 * This is the model class for table "expense_approvals".
 *
 * @property int $approval_id
 * @property int $expense_id
 * @property int $approval_status_id
 * @property int|null $approved_by
 * @property string|null $comments
 * @property string|null $decision_date
 *
 * @property ApprovalStatuses $approvalStatus
 * @property Users $approvedBy
 * @property Expenses $expense
 */
class ExpenseApprovals extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'expense_approvals';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['approved_by', 'comments', 'decision_date'], 'default', 'value' => null],
            [['expense_id', 'approval_status_id'], 'required'],
            [['expense_id', 'approval_status_id', 'approved_by'], 'integer'],
            [['decision_date'], 'safe'],
            [['comments'], 'string', 'max' => 255],
            [['expense_id'], 'unique'],
            [['expense_id'], 'exist', 'skipOnError' => true, 'targetClass' => Expenses::class, 'targetAttribute' => ['expense_id' => 'expense_id']],
            [['approval_status_id'], 'exist', 'skipOnError' => true, 'targetClass' => ApprovalStatuses::class, 'targetAttribute' => ['approval_status_id' => 'approval_status_id']],
            [['approved_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['approved_by' => 'user_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'approval_id' => 'Approval ID',
            'expense_id' => 'Expense ID',
            'approval_status_id' => 'Approval Status ID',
            'approved_by' => 'Approved By',
            'comments' => 'Comments',
            'decision_date' => 'Decision Date',
        ];
    }

    /**
     * Gets query for [[ApprovalStatus]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getApprovalStatus()
    {
        return $this->hasOne(ApprovalStatuses::class, ['approval_status_id' => 'approval_status_id']);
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
     * Gets query for [[Expense]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExpense()
    {
        return $this->hasOne(Expenses::class, ['expense_id' => 'expense_id']);
    }

}
