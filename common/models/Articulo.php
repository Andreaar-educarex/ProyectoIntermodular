<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;

/**
 * This is the model class for table "articulo".
 *
 * @property int $id_producto
 * @property string $nombre
 * @property string $descripcion
 * @property float $precio
 * @property string|null $imagen
 * @property string|null $acabado
 * @property int $id_categoria
 */
class Articulo extends ActiveRecord
{
    public $imageFile;

    public static function tableName()
    {
        return 'articulo';
    }

    public function rules()
    {
        return [
            [['nombre', 'descripcion', 'precio', 'id_categoria'], 'required'],

            [['descripcion'], 'string'],
            [['precio'], 'number'],
            [['id_categoria'], 'integer'],

            [['nombre'], 'string', 'max' => 100],
            [['imagen'], 'string', 'max' => 255],
            [['acabado'], 'string', 'max' => 50],

            [['nombre'], 'unique'],

            [['imageFile'], 'file', 'extensions' => 'png, jpg, jpeg', 'skipOnEmpty' => true],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id_producto' => 'ID',
            'nombre' => 'Nombre',
            'descripcion' => 'Descripción',
            'precio' => 'Precio',
            'imagen' => 'Imagen',
            'acabado' => 'Acabado',
            'id_categoria' => 'Categoría',
        ];
    }

    public function getCategoria()
    {
        return $this->hasOne(Categoria::class, ['id_categoria' => 'id_categoria']);
    }

    public function upload()
    {
        if ($this->imageFile) {

            $fileName = uniqid() . '.' . $this->imageFile->extension;

            $this->imageFile->saveAs(
                Yii::getAlias('@backend/web/uploads/') . $fileName
            );

            $this->imagen = $fileName;
        }

        return true;
    }
}