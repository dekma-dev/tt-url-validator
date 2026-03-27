<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\web\NotFoundHttpException;
use app\models\Link;
use app\models\ClickLog;
use app\helpers\QrHelper;

class UrlController extends Controller
{
    public function actionCreate()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $url = trim(Yii::$app->request->post('url', ''));

        if (empty($url)) {
            return ['success' => false, 'message' => 'Введите URL'];
        }

        $existing = Link::find()->where(['original_url' => $url])->one();
        if ($existing) {
            return [
                'success' => true,
                'short_url' => $existing->getShortUrl(),
                'qr' => QrHelper::generate($existing->getShortUrl()),
            ];
        }

        $model = new Link();
        $model->original_url = $url;

        if (!$model->validate(['original_url'])) {
            return ['success' => false, 'message' => $model->getFirstError('original_url')];
        }

        if (!$this->checkUrlAvailable($url)) {
            return ['success' => false, 'message' => 'Данный URL не доступен'];
        }

        $model->generateCode();

        if ($model->save()) {
            $shortUrl = $model->getShortUrl();
            return [
                'success' => true,
                'short_url' => $shortUrl,
                'qr' => QrHelper::generate($shortUrl),
            ];
        }

        return ['success' => false, 'message' => 'Ошибка при сохранении'];
    }

    public function actionRedirect($code)
    {
        $link = Link::find()->where(['code' => $code])->one();

        if (!$link) {
            throw new NotFoundHttpException('Ссылка не найдена');
        }

        $link->updateCounters(['clicks' => 1]);

        $log = new ClickLog();
        $log->link_id = $link->id;
        $log->ip = Yii::$app->request->userIP ?? '0.0.0.0';
        $log->save();

        return $this->redirect($link->original_url, 301);
    }

    private function checkUrlAvailable($url)
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_NOBODY => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; LinkChecker/1.0)',
        ]);

        curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_errno($ch);
        curl_close($ch);

        if ($error || $httpCode === 0 || $httpCode >= 400) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 10,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; LinkChecker/1.0)',
            ]);

            curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_errno($ch);
            curl_close($ch);
        }

        if ($error || $httpCode === 0 || $httpCode >= 400) {
            return false;
        }

        return true;
    }
}
