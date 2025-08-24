<?php

namespace app\models;

use yii\base\Model;
use app\models\ApprovalStatuses;
use yii\data\ActiveDataProvider;

/**
 * ApprovalStatusesSearch represents the model behind the search form of `app\models\ApprovalStatuses`.
 */
class ApprovalStatusesSearch extends ApprovalStatuses
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['approval_status_id'], 'integer'],
            [['status_name'], 'safe'],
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
        $query = ApprovalStatuses::find();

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
            'approval_status_id' => $this->approval_status_id,
        ]);

        $query->andFilterWhere(['like', 'status_name', $this->status_name]);

        return $dataProvider;
    }
}
