<?php

class Book extends CActiveRecord
{
    public function tableName()
    {
        return 'books';
    }

    public function rules()
    {
        return array(
            array('title, author, category_id', 'required'),

            array('quantity, available_quantity, category_id', 'numerical', 'integerOnly'=>true),

            array('quantity', 'numerical', 'min'=>1),

            array('available_quantity', 'numerical', 'min'=>0),
            array('isbn', 'unique'),

            array('title', 'length', 'max'=>255),
            array('author', 'length', 'max'=>150),
            array('isbn', 'length', 'max'=>20),
            array('publisher', 'length', 'max'=>150),

            array('id, title, author, isbn, category_id, publisher, publication_year, quantity, available_quantity', 'safe', 'on'=>'search'),
        );
    }

    public function relations()
    {
        return array(
            'category' => array(
                self::BELONGS_TO,
                'Category',
                'category_id'
            ),
        );
    }

    public static function model($className=__CLASS__)
    {
        return parent::model($className);
    }
}