<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Budgets;

/**
 * BudgetsSearch represents the model behind the search form of `app\models\Budgets`.
 */
class BudgetsSearch extends Budgets
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['budget_id', 'branch_id', 'category_id', 'period_year', 'period_month'], 'integer'],
            [['amount'], 'number'],
            [['created_at'], 'safe'],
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
        $query = Budgets::find();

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
            'budget_id' => $this->budget_id,
            'branch_id' => $this->branch_id,
            'category_id' => $this->category_id,
            'period_year' => $this->period_year,
            'period_month' => $this->period_month,
            'amount' => $this->amount,
            'created_at' => $this->created_at,
        ]);

        return $dataProvider;
    }
}
