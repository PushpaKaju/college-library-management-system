
<?php

class BookIssue extends CActiveRecord
{
    // Connect to the book_issues table
    public function tableName()
    {
        return 'book_issues';
    }

    // Validation rules
    public function rules()
    {
        return array(
           array('member_id, issue_date, due_date', 'required'),

            array('member_id, book_id', 'numerical', 'integerOnly'=>true),

            array('status', 'length', 'max'=>10),

            array('return_date, status, created_at', 'safe'),
        );
    }

    // Relationships with Member and Book models
    public function relations()
    {
        return array(
            'member' => array(
                self::BELONGS_TO,
                'Member',
                'member_id'
            ),

            'book' => array(
                self::BELONGS_TO,
                'Book',
                'book_id'
            ),
        );
    }

    public static function model($className=__CLASS__)
    {
        return parent::model($className);
    }
}
