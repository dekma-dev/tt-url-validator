<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * @property int $id
 * @property int $link_id
 * @property string $ip
 * @property int $created_at
 */
class ClickLog extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%click_log}}';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => false,
            ],
        ];
    }

    public function rules()
    {
        return [
            ['link_id', 'required'],
            ['link_id', 'integer'],
            ['ip', 'required'],
            ['ip', 'string', 'max' => 45],
        ];
    }

    public function getLink()
    {
        return $this->hasOne(Link::class, ['id' => 'link_id']);
    }
}
