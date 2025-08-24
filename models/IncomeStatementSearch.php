<?php

namespace app\models;

use yii\base\Model;
use app\models\IncomeStatement;
use yii\data\ActiveDataProvider;

/**
 * IncomeStatementSearch represents the model behind the search form of `app\models\IncomeStatement`.
 */
class IncomeStatementSearch extends IncomeStatement
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['statement_id', 'branch_id', 'prepared_by', 'approved_by'], 'integer'],
            [['period_start', 'period_end', 'approved_at', 'generated_at', 'notes'], 'safe'],
            [['total_revenue', 'revenue_services', 'revenue_products', 'other_income', 'total_expense', 'expense_salaries', 'expense_rent', 'expense_utilities', 'expense_marketing', 'expense_misc', 'gross_profit', 'profit_margin', 'net_income'], 'number'],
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
        $query = IncomeStatement::find();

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
            'statement_id' => $this->statement_id,
            'branch_id' => $this->branch_id,
            'period_start' => $this->period_start,
            'period_end' => $this->period_end,
            'total_revenue' => $this->total_revenue,
            'revenue_services' => $this->revenue_services,
            'revenue_products' => $this->revenue_products,
            'other_income' => $this->other_income,
            'total_expense' => $this->total_expense,
            'expense_salaries' => $this->expense_salaries,
            'expense_rent' => $this->expense_rent,
            'expense_utilities' => $this->expense_utilities,
            'expense_marketing' => $this->expense_marketing,
            'expense_misc' => $this->expense_misc,
            'gross_profit' => $this->gross_profit,
            'profit_margin' => $this->profit_margin,
            'net_income' => $this->net_income,
            'prepared_by' => $this->prepared_by,
            'approved_by' => $this->approved_by,
            'approved_at' => $this->approved_at,
            'generated_at' => $this->generated_at,
        ]);

        $query->andFilterWhere(['like', 'notes', $this->notes]);

        return $dataProvider;
    }
}
