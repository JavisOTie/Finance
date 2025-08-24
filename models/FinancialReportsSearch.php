<?php

namespace app\models;

use yii\base\Model;
use app\models\FinancialReports;
use yii\data\ActiveDataProvider;

/**
 * FinancialReportsSearch represents the model behind the search form of `app\models\FinancialReports`.
 */
class FinancialReportsSearch extends FinancialReports
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['report_id', 'branch_id', 'created_by'], 'integer'],
            [['report_type', 'period_start', 'period_end', 'created_at'], 'safe'],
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
        $query = FinancialReports::find();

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
            'report_id' => $this->report_id,
            'branch_id' => $this->branch_id,
            'period_start' => $this->period_start,
            'period_end' => $this->period_end,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
        ]);

        $query->andFilterWhere(['like', 'report_type', $this->report_type]);

        return $dataProvider;
    }
}
