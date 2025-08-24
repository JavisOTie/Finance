<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "journal_lines".
 *
 * @property int $line_id
 * @property int $journal_id
 * @property int $account_id
 * @property float $debit
 * @property float $credit
 *
 * @property Account $account
 * @property Journals $journal
 */
class JournalLines extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'journal_lines';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['credit'], 'default', 'value' => 0.00],
            [['journal_id', 'account_id'], 'required'],
            [['journal_id', 'account_id'], 'integer'],
            [['debit', 'credit'], 'number'],
            [['account_id'], 'exist', 'skipOnError' => true, 'targetClass' => Account::class, 'targetAttribute' => ['account_id' => 'account_id']],
            [['journal_id'], 'exist', 'skipOnError' => true, 'targetClass' => Journals::class, 'targetAttribute' => ['journal_id' => 'journal_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'line_id' => 'Line ID',
            'journal_id' => 'Journal ID',
            'account_id' => 'Account ID',
            'debit' => 'Debit',
            'credit' => 'Credit',
        ];
    }

    /**
     * Gets query for [[Account]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAccount()
    {
        return $this->hasOne(Account::class, ['account_id' => 'account_id']);
    }

    /**
     * Gets query for [[Journal]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getJournal()
    {
        return $this->hasOne(Journals::class, ['journal_id' => 'journal_id']);
    }

}
