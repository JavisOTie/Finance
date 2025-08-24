<?php

namespace app\models;

use Yii;
use app\models\Roles;
use app\models\Branches;
use app\models\Expenses;
use app\models\Employees;
use app\models\PurchaseOrders;
use app\models\ExpenseReceipts;
use app\models\ExpenseApprovals;

/**
 * This is the model class for table "users".
 *
 * @property int $user_id
 * @property string $username
 * @property string $email
 * @property string $password_hash
 * @property int $role_id
 * @property int|null $branch_id
 * @property int $status
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Branches $branch
 * @property Employees $employees
 * @property ExpenseApprovals[] $expenseApprovals
 * @property ExpenseReceipts[] $expenseReceipts
 * @property Expenses[] $expenses
 * @property PurchaseOrders[] $purchaseOrders
 * @property Roles $role
 */
class Users extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'users';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['branch_id'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 1],
            [['username', 'email', 'password_hash', 'role_id'], 'required'],
            [['role_id', 'branch_id', 'status'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['username'], 'string', 'max' => 80],
            [['email'], 'string', 'max' => 150],
            [['password_hash'], 'string', 'max' => 255],
            [['username'], 'unique'],
            [['email'], 'unique'],
            [['branch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Branches::class, 'targetAttribute' => ['branch_id' => 'branch_id']],
            [['role_id'], 'exist', 'skipOnError' => true, 'targetClass' => Roles::class, 'targetAttribute' => ['role_id' => 'role_id']],
             ['email', 'email', 'message' => 'Please enter a valid email address with @ sign.'],
            
            // Ensure unique email (optional but recommended)
            ['email', 'unique', 'message' => 'This email is already registered.'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'user_id' => 'User ID',
            'username' => 'Username',
            'email' => 'Email',
            'password_hash' => 'Password Hash',
            'role_id' => 'Role ID',
            'branch_id' => 'Branch ID',
            'status' => 'Status',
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
     * Gets query for [[Employees]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEmployees()
    {
        return $this->hasOne(Employees::class, ['user_id' => 'user_id']);
    }

    /**
     * Gets query for [[ExpenseApprovals]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExpenseApprovals()
    {
        return $this->hasMany(ExpenseApprovals::class, ['approved_by' => 'user_id']);
    }

    /**
     * Gets query for [[ExpenseReceipts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExpenseReceipts()
    {
        return $this->hasMany(ExpenseReceipts::class, ['uploaded_by' => 'user_id']);
    }

    /**
     * Gets query for [[Expenses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExpenses()
    {
        return $this->hasMany(Expenses::class, ['created_by' => 'user_id']);
    }

    /**
     * Gets query for [[PurchaseOrders]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPurchaseOrders()
    {
        return $this->hasMany(PurchaseOrders::class, ['created_by' => 'user_id']);
    }

    /**
     * Gets query for [[Role]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRole()
    {
        return $this->hasOne(Roles::class, ['role_id' => 'role_id']);
    }

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['access_token' => $token]);
    }

    public function getId()
    {
        return $this->user_id;
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    // For LoginForm
    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username, 'status' => 1]);
    }
}



