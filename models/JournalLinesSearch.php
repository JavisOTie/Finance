<?php

namespace app\models;

use yii\base\Model;
use app\models\JournalLines;
use yii\data\ActiveDataProvider;

/**
 * JournalLinesSearch represents the model behind the search form of `app\models\JournalLines`.
 */
class JournalLinesSearch extends JournalLines
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['line_id', 'journal_id', 'account_id'], 'integer'],
            [['debit', 'credit'], 'number'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @param string|null $formName Form name to be used into `->load()` method.
     *
     * @return ActiveDataProvider
     */
    public function search($params, $formName = null)
    {
        $query = JournalLines::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 5, //  control how many items per page
            ],
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'line_id' => $this->line_id,
            'journal_id' => $this->journal_id,
            'account_id' => $this->account_id,
            'debit' => $this->debit,
            'credit' => $this->credit,
        ]);

        return $dataProvider;
    }
}
