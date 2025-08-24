<?php

namespace app\models;

use yii\base\Model;
use app\models\TransactionTypes;
use yii\data\ActiveDataProvider;

/**
 * TransactionTypesSearch represents the model behind the search form of `app\models\TransactionTypes`.
 */
class TransactionTypesSearch extends TransactionTypes
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['transaction_type_id'], 'integer'],
            [['transaction_type_name'], 'safe'],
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
        $query = TransactionTypes::find();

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
            'transaction_type_id' => $this->transaction_type_id,
        ]);

        $query->andFilterWhere(['like', 'transaction_type_name', $this->transaction_type_name]);

        return $dataProvider;
    }
}
