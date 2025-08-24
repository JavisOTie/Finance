<?php

namespace app\models;

use Yii;
use app\models\Users;
use app\models\Expenses;

/**
 * This is the model class for table "expense_receipts".
 *
 * @property int $receipt_id
 * @property int $expense_id
 * @property string $file_path
 * @property int $uploaded_by
 * @property string $uploaded_at
 *
 * @property Expenses $expense
 * @property Users $uploadedBy
 */
class ExpenseReceipts extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'expense_receipts';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['expense_id', 'file_path', 'uploaded_by'], 'required'],
            [['expense_id', 'uploaded_by'], 'integer'],
            [['uploaded_at'], 'safe'],
            [['file_path'], 'string', 'max' => 255],
            [['expense_id'], 'exist', 'skipOnError' => true, 'targetClass' => Expenses::class, 'targetAttribute' => ['expense_id' => 'expense_id']],
            [['uploaded_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['uploaded_by' => 'user_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'receipt_id' => 'Receipt ID',
            'expense_id' => 'Expense ID',
            'file_path' => 'File Path',
            'uploaded_by' => 'Uploaded By',
            'uploaded_at' => 'Uploaded At',
        ];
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

    /**
     * Gets query for [[UploadedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUploadedBy()
    {
        return $this->hasOne(Users::class, ['user_id' => 'uploaded_by']);
    }

}
