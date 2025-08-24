<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "txn_types".
 *
 * @property int $txn_type_id
 * @property string $type_name
 */
class TxnTypes extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'txn_types';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type_name'], 'required'],
            [['type_name'], 'string', 'max' => 40],
            [['type_name'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'txn_type_id' => 'Txn Type ID',
            'type_name' => 'Type Name',
        ];
    }

}
