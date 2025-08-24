<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\IncomeStatements;

/**
 * IncomeStatementsSearch represents the model behind the search form of `app\models\IncomeStatements`.
 */
class IncomeStatementsSearch extends IncomeStatements
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['statement_id', 'branch_id'], 'integer'],
            [['period_start', 'period_end', 'generated_at'], 'safe'],
            [['total_revenue', 'total_expense', 'net_income'], 'number'],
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
        $query = IncomeStatements::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'statement_id' => $this->statement_id,
            'branch_id' => $this->branch_id,
            'period_start' => $this->period_start,
            'period_end' => $this->period_end,
            'total_revenue' => $this->total_revenue,
            'total_expense' => $this->total_expense,
            'net_income' => $this->net_income,
            'generated_at' => $this->generated_at,
        ]);

        return $dataProvider;
    }
}
