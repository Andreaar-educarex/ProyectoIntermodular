<?php

namespace common\models;

use yii\db\ActiveRecord;

class Categoria extends ActiveRecord
{
    public static function tableName()
    {
        return 'categoria';
    }

    public function rules()
    {
        return [
            [['nombre'], 'required'],
            [['nombre'], 'string', 'max' => 50],
            [['nombre'], 'unique'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id_categoria' => 'ID',
            'nombre' => 'Nombre',
        ];
    }

    public function getArticulos()
    {
        return $this->hasMany(Articulo::class, ['id_categoria' => 'id_categoria']);
    }
}