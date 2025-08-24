<?php

namespace app\models;

use Yii;
use app\models\Branches;
use app\models\PurchaseOrders;
/**
 * This is the model class for table "vendors".
 *
 * @property int $vendor_id
 * @property int $branch_id
 * @property string $vendor_name
 * @property string|null $contact_info
 *
 * @property Branches $branch
 * @property PurchaseOrders[] $purchaseOrders
 */
class Vendors extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'vendors';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['contact_info'], 'default', 'value' => null],
            [['branch_id', 'vendor_name'], 'required'],
            [['branch_id'], 'integer'],
            [['vendor_name'], 'string', 'max' => 150],
            [['contact_info'], 'string', 'max' => 255],
            [['branch_id', 'vendor_name'], 'unique', 'targetAttribute' => ['branch_id', 'vendor_name']],
            [['branch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Branches::class, 'targetAttribute' => ['branch_id' => 'branch_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'vendor_id' => 'Vendor ID',
            'branch_id' => 'Branch ID',
            'vendor_name' => 'Vendor Name',
            'contact_info' => 'Contact Info',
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
     * Gets query for [[PurchaseOrders]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPurchaseOrders()
    {
        return $this->hasMany(PurchaseOrders::class, ['vendor_id' => 'vendor_id']);
    }

}
