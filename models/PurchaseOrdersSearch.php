<?php

namespace app\models;

use yii\base\Model;
use app\models\PurchaseOrders;
use yii\data\ActiveDataProvider;

/**
 * PurchaseOrdersSearch represents the model behind the search form of `app\models\PurchaseOrders`.
 */
class PurchaseOrdersSearch extends PurchaseOrders
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['po_id', 'branch_id', 'vendor_id', 'created_by'], 'integer'],
            [['order_date', 'status', 'created_at'], 'safe'],
            [['total_amount'], 'number'],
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
        $query = PurchaseOrders::find();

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
            'po_id' => $this->po_id,
            'branch_id' => $this->branch_id,
            'vendor_id' => $this->vendor_id,
            'order_date' => $this->order_date,
            'total_amount' => $this->total_amount,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
        ]);

        $query->andFilterWhere(['like', 'status', $this->status]);

        return $dataProvider;
    }
}
