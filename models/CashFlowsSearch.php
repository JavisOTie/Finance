<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\CashFlows;

/**
 * CashFlowsSearch represents the model behind the search form of `app\models\CashFlows`.
 */
class CashFlowsSearch extends CashFlows
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cashflow_id', 'branch_id'], 'integer'],
            [['period_start', 'period_end', 'generated_at'], 'safe'],
            [['cash_in', 'cash_out', 'net_cash'], 'number'],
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
        $query = CashFlows::find();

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
            'cashflow_id' => $this->cashflow_id,
            'branch_id' => $this->branch_id,
            'period_start' => $this->period_start,
            'period_end' => $this->period_end,
            'cash_in' => $this->cash_in,
            'cash_out' => $this->cash_out,
            'net_cash' => $this->net_cash,
            'generated_at' => $this->generated_at,
        ]);

        return $dataProvider;
    }
}
