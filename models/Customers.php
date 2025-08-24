<?php

namespace app\models;

use Yii;
use app\models\Branches;
/**
 * This is the model class for table "customers".
 *
 * @property int $customer_id
 * @property int $branch_id
 * @property string $full_name
 * @property string|null $dob
 * @property string|null $email
 * @property string|null $phone_number
 * @property string|null $address
 * @property string $created_at
 *
 * @property Branches $branch
 */
class Customers extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'customers';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['dob', 'email', 'phone_number', 'address'], 'default', 'value' => null],
            [['branch_id', 'full_name'], 'required'],
            [['branch_id'], 'integer'],
            [['dob', 'created_at'], 'safe'],
            [['full_name', 'email'], 'string', 'max' => 150],
            [['phone_number'], 'string', 'max' => 40],
             ['phone_number', 'match', 'pattern' => '/^\+?[0-9]{7,15}$/', 
                'message' => 'Phone number must contain only digits and can start with +'],
            ['phone_number', 'unique', 'message' => 'This phone number has already been used.'],
            [['address'], 'string', 'max' => 255],
             ['email', 'email'], // ensures proper email format (includes @)
            ['email', 'unique', 'message' => 'This email has already been taken.'],
            [['branch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Branches::class, 'targetAttribute' => ['branch_id' => 'branch_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'customer_id' => 'Customer Name',
            'branch_id' => 'Branch Name',
            'full_name' => 'Full Name',
            'dob' => 'Date of Birth',
            'email' => 'Email',
            'phone_number' => 'Phone Number',
            'address' => 'Address',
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

}
