<?php

namespace app\models;

use yii\base\Model;
use app\models\BalanceSheets;
use yii\data\ActiveDataProvider;

/**
 * BalanceSheetsSearch represents the model behind the search form of `app\models\BalanceSheets`.
 */
class BalanceSheetsSearch extends BalanceSheets
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['sheet_id', 'branch_id'], 'integer'],
            [['report_date', 'created_at'], 'safe'],
            [['total_assets', 'total_liabilities', 'total_equity'], 'number'],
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
        $query = BalanceSheets::find();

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
            'sheet_id' => $this->sheet_id,
            'branch_id' => $this->branch_id,
            'report_date' => $this->report_date,
            'total_assets' => $this->total_assets,
            'total_liabilities' => $this->total_liabilities,
            'total_equity' => $this->total_equity,
            'created_at' => $this->created_at,
        ]);

        return $dataProvider;
    }
}
