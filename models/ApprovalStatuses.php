<?php

namespace app\models;

use Yii;
use app\models\ExpenseApprovals;
/**
 * This is the model class for table "approval_statuses".
 *
 * @property int $approval_status_id
 * @property string $status_name
 *
 * @property ExpenseApprovals[] $expenseApprovals
 */
class ApprovalStatuses extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'approval_statuses';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status_name'], 'required'],
            [['status_name'], 'string', 'max' => 30],
            [['status_name'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'approval_status_id' => 'Approval Status ID',
            'status_name' => 'Status Name',
        ];
    }

    /**
     * Gets query for [[ExpenseApprovals]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExpenseApprovals()
    {
        return $this->hasMany(ExpenseApprovals::class, ['approval_status_id' => 'approval_status_id']);
    }

}
