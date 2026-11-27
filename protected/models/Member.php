
<?php

class Member extends CActiveRecord
{
    // Connect this model to the members table
    public function tableName()
    {
        return 'members';
    }

    // Validation rules
    public function rules()
    {
        return array(
            array('full_name, member_type', 'required'),

            array('full_name', 'length', 'max'=>150),
            array('email', 'length', 'max'=>150),
            array('phone', 'length', 'max'=>20),
            array('address', 'length', 'max'=>255),

            array('email', 'email'),
            array('email', 'unique'),

            array('id, full_name, member_type, email, phone, address, created_at', 'safe', 'on'=>'search'),
        );
    }

    // Model labels
    public function attributeLabels()
    {
        return array(
            'id' => 'Member ID',
            'full_name' => 'Full Name',
            'member_type' => 'Member Type',
            'email' => 'Email Address',
            'phone' => 'Phone Number',
            'address' => 'Address',
            'created_at' => 'Registration Date',
        );
    }

    public static function model($className=__CLASS__)
    {
        return parent::model($className);
    }
}
