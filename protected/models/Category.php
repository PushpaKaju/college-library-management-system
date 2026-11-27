<?php

class Category extends CActiveRecord
{
    // Connect this model to the categories table
    public function tableName()
    {
        return 'categories';
    }

    // Validation rules
    public function rules()
    {
        return array(
            array('name', 'required'),
            array('name', 'length', 'max'=>100),
            array('name', 'unique'),
            array('description', 'safe'),
        );
    }

    // Return the model instance
    public static function model($className=__CLASS__)
    {
        return parent::model($className);
    }
}