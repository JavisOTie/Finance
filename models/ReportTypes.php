<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "report_types".
 *
 * @property int $report_type_id
 * @property string $type_name
 */
class ReportTypes extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'report_types';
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
            'report_type_id' => 'Report Type ID',
            'type_name' => 'Type Name',
        ];
    }

}
