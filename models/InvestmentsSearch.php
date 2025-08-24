<?php

namespace app\models;

use yii\base\Model;
use app\models\Investments;
use yii\data\ActiveDataProvider;

/**
 * InvestmentsSearch represents the model behind the search form of `app\models\Investments`.
 */
class InvestmentsSearch extends Investments
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['investment_id', 'branch_id'], 'integer'],
            [['investment_type', 'start_date', 'maturity_date', 'status', 'created_at'], 'safe'],
            [['amount'], 'number'],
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
        $query = Investments::find();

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
            'investment_id' => $this->investment_id,
            'branch_id' => $this->branch_id,
            'amount' => $this->amount,
            'start_date' => $this->start_date,
            'maturity_date' => $this->maturity_date,
            'created_at' => $this->created_at,
        ]);

        $query->andFilterWhere(['like', 'investment_type', $this->investment_type])
            ->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
