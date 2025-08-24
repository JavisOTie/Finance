<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "audit_logs".
 *
 * @property int $log_id
 * @property int|null $branch_id
 * @property int|null $user_id
 * @property string $action
 * @property string|null $ip_address
 * @property string $created_at
 *
 * @property Branches $branch
 * @property Users $user
 */
class AuditLogs extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'audit_logs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['branch_id', 'user_id', 'ip_address'], 'default', 'value' => null],
            [['branch_id', 'user_id'], 'integer'],
            [['action'], 'required'],
            [['created_at'], 'safe'],
            [['action'], 'string', 'max' => 200],
            [['ip_address'], 'string', 'max' => 45],
            [['branch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Branches::class, 'targetAttribute' => ['branch_id' => 'branch_id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'user_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'log_id' => 'Log ID',
            'branch_id' => 'Branch Name',
            'user_id' => 'User Name',
            'action' => 'Action',
            'ip_address' => ' Address',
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
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['user_id' => 'user_id']);
    }

}
