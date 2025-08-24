<?php

namespace app\models;

use Yii;
use app\models\Users;
use app\models\Vendors;
use app\models\Branches;
/**
 * This is the model class for table "purchase_orders".
 *
 * @property int $po_id
 * @property int $branch_id
 * @property int $vendor_id
 * @property string $order_date
 * @property string $status
 * @property float $total_amount
 * @property int $created_by
 * @property string $created_at
 *
 * @property Branches $branch
 * @property Users $createdBy
 * @property Vendors $vendor
 */
class PurchaseOrders extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'purchase_orders';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['total_amount'], 'default', 'value' => 0.00],
            [['branch_id', 'vendor_id', 'order_date', 'status', 'created_by'], 'required'],
            [['branch_id', 'vendor_id', 'created_by'], 'integer'],
            [['order_date', 'created_at'], 'safe'],
            [['total_amount'], 'number'],
            [['status'], 'string', 'max' => 20],
            [['branch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Branches::class, 'targetAttribute' => ['branch_id' => 'branch_id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['created_by' => 'user_id']],
            [['vendor_id'], 'exist', 'skipOnError' => true, 'targetClass' => Vendors::class, 'targetAttribute' => ['vendor_id' => 'vendor_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'po_id' => 'Po ID',
            'branch_id' => 'Branch Name',
            'vendor_id' => 'Vendor Name',
            'order_date' => 'Order Date',
            'status' => 'Status',
            'total_amount' => 'Total Amount(Ksh)',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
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
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(Users::class, ['user_id' => 'created_by']);
    }

    /**
     * Gets query for [[Vendor]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVendor()
    {
        return $this->hasOne(Vendors::class, ['vendor_id' => 'vendor_id']);
    }

}
