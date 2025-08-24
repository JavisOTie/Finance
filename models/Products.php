<?php

namespace app\models;

use Yii;
use app\models\Branches;
use app\models\Expenses;
use app\models\ProductTypes;
/**
 * This is the model class for table "products".
 *
 * @property int $product_id
 * @property int $branch_id
 * @property int $product_type_id
 * @property string $product_name
 * @property float|null $interest_rate
 * @property float|null $minimum_balance
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Branches $branch
 * @property Expenses[] $expenses
 * @property ProductTypes $productType
 */
class Products extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'products';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['interest_rate', 'minimum_balance'], 'default', 'value' => null],
            [['branch_id', 'product_type_id', 'product_name'], 'required'],
            [['branch_id', 'product_type_id'], 'integer'],
            [['interest_rate', 'minimum_balance'], 'number'],
            [['created_at', 'updated_at'], 'safe'],
            [['product_name'], 'string', 'max' => 120],
            [['branch_id', 'product_name'], 'unique', 'targetAttribute' => ['branch_id', 'product_name']],
            [['branch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Branches::class, 'targetAttribute' => ['branch_id' => 'branch_id']],
            [['product_type_id'], 'exist', 'skipOnError' => true, 'targetClass' => ProductTypes::class, 'targetAttribute' => ['product_type_id' => 'product_type_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'product_id' => 'Product ID',
            'branch_id' => 'Branch Name',
            'product_type_id' => 'Product Type ',
            'product_name' => 'Product Name',
            'interest_rate' => 'Interest Rate(%)',
            'minimum_balance' => 'Minimum Balance(Ksh)',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Branch]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBranch()
    {
        return $this->hasOne(Branches::class, ['branch_id' => 'branch_id']);
    }

    /**
     * Gets query for [[Expenses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExpenses()
    {
        return $this->hasMany(Expenses::class, ['product_id' => 'product_id']);
    }

    /**
     * Gets query for [[ProductType]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductType()
    {
        return $this->hasOne(ProductTypes::class, ['product_type_id' => 'product_type_id']);
    }

}
