<?php

namespace app\models;

use yii\base\Model;
use app\models\Loans;
use yii\data\ActiveDataProvider;

/**
 * LoansSearch represents the model behind the search form of `app\models\Loans`.
 */
class LoansSearch extends Loans
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['loan_id', 'branch_id', 'customer_id'], 'integer'],
            [['borrower_name', 'start_date', 'due_date', 'status', 'created_at'], 'safe'],
            [['loan_amount', 'interest_rate'], 'number'],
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
        $query = Loans::find();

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
            'loan_id' => $this->loan_id,
            'branch_id' => $this->branch_id,
            'customer_id' => $this->customer_id,
            'loan_amount' => $this->loan_amount,
            'interest_rate' => $this->interest_rate,
            'start_date' => $this->start_date,
            'due_date' => $this->due_date,
            'created_at' => $this->created_at,
        ]);

        $query->andFilterWhere(['like', 'borrower_name', $this->borrower_name])
            ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
