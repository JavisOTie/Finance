<?php

namespace app\models;

use Yii;
use app\models\Users;
use app\models\Branches;

/**
 * This is the model class for table "employees".
 *
 * @property int $employee_id
 * @property int $user_id
 * @property int $branch_id
 * @property string $full_name
 * @property string|null $position
 * @property string|null $email
 * @property string|null $phone_number
 * @property string|null $hire_date
 *
 * @property Branches $branch
 * @property Users $user
 */
class Employees extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'employees';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['position', 'email', 'phone_number', 'hire_date'], 'default', 'value' => null],
            [['user_id', 'branch_id', 'full_name'], 'required'],
            [['user_id', 'branch_id'], 'integer'],
            [['hire_date'], 'safe'],
            [['full_name', 'email'], 'string', 'max' => 150],
             ['email', 'email', 'message' => 'Please enter a valid email address with @ .'],
            ['email', 'unique', 'message' => 'This email address has already been taken.'],

            [['position'], 'string', 'max' => 100],
            [['phone_number'], 'string', 'max' => 40],
            
             ['phone_number', 'match', 'pattern' => '/^\+?[0-9]{7,15}$/', 
                'message' => 'Phone number must contain only digits and can start with +'],
            ['phone_number', 'unique', 'message' => 'This phone number has already been used.'],
            [['user_id'], 'unique'],
            [['branch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Branches::class, 'targetAttribute' => ['branch_id' => 'branch_id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'user_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'employee_id' => 'Employee ID',
            'user_id' => 'User Name',
            'branch_id' => 'Branch Name',
            'full_name' => 'Full Name',
            'position' => 'Position',
            'email' => 'Email',
            'phone_number' => 'Phone Number',
            'hire_date' => 'Hire Date',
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
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['user_id' => 'user_id']);
    }

}
