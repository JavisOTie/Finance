<?php

namespace app\models;

use Yii;
use app\models\Users;
use app\models\Budgets;
use app\models\Vendors;
use app\models\Expenses;
use app\models\Products;
use app\models\Customers;
use app\models\Employees;
use app\models\PurchaseOrders;

/**
 * This is the model class for table "branches".
 *
 * @property int $branch_id
 * @property string $branch_name
 * @property string $branch_code
 * @property string|null $location
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Budgets[] $budgets
 * @property Customers[] $customers
 * @property Employees[] $employees
 * @property Expenses[] $expenses
 * @property Products[] $products
 * @property PurchaseOrders[] $purchaseOrders
 * @property Users[] $users
 * @property Vendors[] $vendors
 */
class Branches extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'branches';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['location'], 'default', 'value' => null],
            [['branch_name', 'branch_code'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['branch_name'], 'string', 'max' => 120],
            [['branch_code'], 'string', 'max' => 20],
            [['location'], 'string', 'max' => 200],
            [['branch_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'branch_id' => 'Branch ID',
            'branch_name' => 'Branch Name',
            'branch_code' => 'Branch Code',
            'location' => 'Location',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Budgets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBudgets()
    {
        return $this->hasMany(Budgets::class, ['branch_id' => 'branch_id']);
    }

    /**
     * Gets query for [[Customers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCustomers()
    {
        return $this->hasMany(Customers::class, ['branch_id' => 'branch_id']);
    }

    /**
     * Gets query for [[Employees]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEmployees()
    {
        return $this->hasMany(Employees::class, ['branch_id' => 'branch_id']);
    }

    /**
     * Gets query for [[Expenses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExpenses()
    {
        return $this->hasMany(Expenses::class, ['branch_id' => 'branch_id']);
    }

    /**
     * Gets query for [[Products]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProducts()
    {
        return $this->hasMany(Products::class, ['branch_id' => 'branch_id']);
    }

    /**
     * Gets query for [[PurchaseOrders]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPurchaseOrders()
    {
        return $this->hasMany(PurchaseOrders::class, ['branch_id' => 'branch_id']);
    }

    /**
     * Gets query for [[Users]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsers()
    {
        return $this->hasMany(Users::class, ['branch_id' => 'branch_id']);
    }

    /**
     * Gets query for [[Vendors]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVendors()
    {
        return $this->hasMany(Vendors::class, ['branch_id' => 'branch_id']);
    }

}
