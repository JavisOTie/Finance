<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "journals".
 *
 * @property int $journal_id
 * @property int $branch_id
 * @property int $txn_type_id
 * @property string $txn_date
 * @property string|null $reference
 * @property string|null $description
 * @property int $created_by
 * @property string $created_at
 *
 * @property Branches $branch
 * @property Users $createdBy
 * @property JournalLines[] $journalLines
 * @property TxnTypes $txnType
 */
class Journals extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'journals';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['reference', 'description'], 'default', 'value' => null],
            [['branch_id', 'txn_type_id', 'txn_date', 'created_by'], 'required'],
            [['branch_id', 'txn_type_id', 'created_by'], 'integer'],
            [['txn_date', 'created_at'], 'safe'],
            [['reference'], 'string', 'max' => 80],
            [['description'], 'string', 'max' => 255],
            [['branch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Branches::class, 'targetAttribute' => ['branch_id' => 'branch_id']],
            [['txn_type_id'], 'exist', 'skipOnError' => true, 'targetClass' => TxnTypes::class, 'targetAttribute' => ['txn_type_id' => 'txn_type_id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['created_by' => 'user_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'journal_id' => 'Journal ID',
            'branch_id' => 'Branch ID',
            'txn_type_id' => 'Txn Type ID',
            'txn_date' => 'Txn Date',
            'reference' => 'Reference',
            'description' => 'Description',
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
     * Gets query for [[JournalLines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getJournalLines()
    {
        return $this->hasMany(JournalLines::class, ['journal_id' => 'journal_id']);
    }

    /**
     * Gets query for [[TxnType]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTxnType()
    {
        return $this->hasOne(TxnTypes::class, ['txn_type_id' => 'txn_type_id']);
    }

}
