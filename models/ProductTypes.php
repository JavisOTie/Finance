<?php

namespace app\models;

use Yii;
use app\models\Products;

/**
 * This is the model class for table "product_types".
 *
 * @property int $product_type_id
 * @property string $type_name
 *
 * @property Products[] $products
 */
class ProductTypes extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product_types';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type_name'], 'required'],
            [['type_name'], 'string', 'max' => 50],
            [['type_name'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'product_type_id' => 'Product Type ID',
            'type_name' => 'Type Name',
        ];
    }

    /**
     * Gets query for [[Products]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProducts()
    {
        return $this->hasMany(Products::class, ['product_type_id' => 'product_type_id']);
    }

}
