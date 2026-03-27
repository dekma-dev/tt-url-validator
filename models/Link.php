<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * @property int $id
 * @property string $original_url
 * @property string $code
 * @property int $clicks
 * @property int $created_at
 */
class Link extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%link}}';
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
            ['original_url', 'required', 'message' => 'Введите URL'],
            ['original_url', 'url', 'defaultScheme' => null, 'validSchemes' => ['http', 'https'], 'message' => 'Невалидный URL. Укажите полный адрес с http:// или https://'],
            ['original_url', 'validateNotLocal'],
            ['code', 'string', 'max' => 10],
            ['code', 'unique'],
        ];
    }

    public function validateNotLocal($attribute)
    {
        $host = parse_url($this->$attribute, PHP_URL_HOST);
        if (!$host) {
            return;
        }

        $ip = gethostbyname($host);
        $privateRanges = [
            '127.0.0.0/8',
            '10.0.0.0/8',
            '172.16.0.0/12',
            '192.168.0.0/16',
            '0.0.0.0/8',
            '169.254.0.0/16',
        ];

        if ($host === 'localhost' || $host === '::1') {
            $this->addError($attribute, 'Ссылки на локальные ресурсы запрещены');
            return;
        }

        $ipLong = ip2long($ip);
        if ($ipLong !== false) {
            foreach ($privateRanges as $range) {
                [$subnet, $mask] = explode('/', $range);
                if (($ipLong & (~((1 << (32 - $mask)) - 1))) === ip2long($subnet)) {
                    $this->addError($attribute, 'Ссылки на локальные ресурсы запрещены');
                    return;
                }
            }
        }
    }

    public function attributeLabels()
    {
        return [
            'original_url' => 'URL',
            'code' => 'Короткий код',
            'clicks' => 'Переходы',
            'created_at' => 'Создано',
        ];
    }

    public function generateCode()
    {
        do {
            $code = $this->randomCode(6);
        } while (self::find()->where(['code' => $code])->exists());

        $this->code = $code;
    }

    public function getShortUrl()
    {
        return Yii::$app->request->hostInfo . '/go/' . $this->code;
    }

    public function getClickLogs()
    {
        return $this->hasMany(ClickLog::class, ['link_id' => 'id']);
    }

    private function randomCode($length)
    {
        $chars = array_merge(range('a', 'z'), range('A', 'Z'), range('0', '9'));
        $code = '';
        for ($i = 0; $i < $length; $i++) {
            $code .= $chars[random_int(0, count($chars) - 1)];
        }
        return $code;
    }
}
