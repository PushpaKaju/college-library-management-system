
<?php

class Fine extends CActiveRecord
{
    public function tableName()
    {
        return 'fines';
    }

    public function rules()
    {
        return array(
            array('issue_id, overdue_days, fine_amount', 'required'),

            array('issue_id, overdue_days', 'numerical', 'integerOnly'=>true),

            array('fine_amount', 'numerical', 'min'=>0),

            array('payment_status', 'length', 'max'=>10),

            array('payment_date, created_at', 'safe'),
        );
    }

    public function relations()
    {
        return array(
            'issue' => array(
                self::BELONGS_TO,
                'BookIssue',
                'issue_id'
            ),
        );
    }

    public function attributeLabels()
    {
        return array(
            'id' => 'Fine ID',
            'issue_id' => 'Issue ID',
            'overdue_days' => 'Overdue Days',
            'fine_amount' => 'Fine Amount (Rs.)',
            'payment_status' => 'Payment Status',
            'payment_date' => 'Payment Date',
            'created_at' => 'Created Date',
        );
    }

    public static function model($className=__CLASS__)
    {
        return parent::model($className);
    }
}
