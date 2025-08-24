<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "transaction_types".
 *
 * @property int $transaction_type_id
 * @property string $transaction_type_name
 *
 * @property Transactions[] $transactions
 */
class TransactionTypes extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transaction_types';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['transaction_type_name'], 'required'],
            [['transaction_type_name'], 'string', 'max' => 50],
            [['transaction_type_name'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'transaction_type_id' => 'Transaction Type ID',
            'transaction_type_name' => 'Transaction Type Name',
        ];
    }

    /**
     * Gets query for [[Transactions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactions()
    {
        return $this->hasMany(Transactions::class, ['transaction_type_id' => 'transaction_type_id']);
    }

}
