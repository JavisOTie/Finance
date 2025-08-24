<?php

namespace app\models;

use yii\base\Model;
use app\models\CashFlow;
use yii\data\ActiveDataProvider;

/**
 * CashFlowSearch represents the model behind the search form of `app\models\CashFlow`.
 */
class CashFlowSearch extends CashFlow
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cashflow_id', 'branch_id', 'fiscal_year', 'fiscal_quarter', 'prepared_by', 'approved_by'], 'integer'],
            [['currency_code', 'period_start', 'period_end', 'status', 'notes', 'generated_at', 'updated_at', 'approved_at'], 'safe'],
            [['opening_balance', 'cash_in', 'cash_out', 'operating_cash_in', 'operating_cash_out', 'investing_cash_in', 'investing_cash_out', 'financing_cash_in', 'financing_cash_out', 'net_operating_cash', 'net_investing_cash', 'net_financing_cash', 'net_cash', 'closing_balance'], 'number'],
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
        $query = CashFlow::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 2, //  control how many items per page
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
            'cashflow_id' => $this->cashflow_id,
            'branch_id' => $this->branch_id,
            'period_start' => $this->period_start,
            'period_end' => $this->period_end,
            'fiscal_year' => $this->fiscal_year,
            'fiscal_quarter' => $this->fiscal_quarter,
            'opening_balance' => $this->opening_balance,
            'cash_in' => $this->cash_in,
            'cash_out' => $this->cash_out,
            'operating_cash_in' => $this->operating_cash_in,
            'operating_cash_out' => $this->operating_cash_out,
            'investing_cash_in' => $this->investing_cash_in,
            'investing_cash_out' => $this->investing_cash_out,
            'financing_cash_in' => $this->financing_cash_in,
            'financing_cash_out' => $this->financing_cash_out,
            'net_operating_cash' => $this->net_operating_cash,
            'net_investing_cash' => $this->net_investing_cash,
            'net_financing_cash' => $this->net_financing_cash,
            'net_cash' => $this->net_cash,
            'closing_balance' => $this->closing_balance,
            'prepared_by' => $this->prepared_by,
            'approved_by' => $this->approved_by,
            'generated_at' => $this->generated_at,
            'updated_at' => $this->updated_at,
            'approved_at' => $this->approved_at,
        ]);

        $query->andFilterWhere(['like', 'currency_code', $this->currency_code])
            ->andFilterWhere(['like', 'status', $this->status])
            ->andFilterWhere(['like', 'notes', $this->notes]);

        return $dataProvider;
    }
}
