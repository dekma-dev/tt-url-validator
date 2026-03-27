<?php

/** @var yii\web\View $this */

use yii\helpers\Url;

$this->title = 'Сервис коротких ссылок';
?>

<div class="site-index">
    <div class="row justify-content-center mt-5">
        <div class="col-md-8">
            <h1 class="text-center mb-4">Сервис коротких ссылок + QR</h1>
            <p class="text-center text-muted mb-4">Вставьте длинную ссылку и получите короткую + QR-код</p>

            <div class="input-group mb-3">
                <input type="text" id="url-input" class="form-control form-control-lg"
                       placeholder="Вставьте ссылку, например https://example.com" autofocus>
                <button class="btn btn-primary btn-lg" type="button" id="btn-shorten">OK</button>
            </div>

            <div id="error-block" class="alert alert-danger d-none" role="alert"></div>

            <div id="result-block" class="card d-none mt-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-5 text-center mb-3 mb-md-0">
                            <img id="qr-image" src="" alt="QR код" class="img-fluid" style="max-width: 220px;">
                        </div>
                        <div class="col-md-7">
                            <h5>Ваша короткая ссылка:</h5>
                            <div class="input-group mb-2">
                                <input type="text" id="short-url" class="form-control" readonly>
                                <button class="btn btn-outline-secondary" type="button" id="btn-copy">Копировать</button>
                            </div>
                            <small class="text-muted" id="copy-ok" style="display:none;">Скопировано!</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$createUrl = Url::to(['url/create']);
$js = <<<JS
$(document).ready(function() {
    var createUrl = '{$createUrl}';

    function shortenUrl() {
        var url = $('#url-input').val().trim();
        if (!url) {
            showError('Введите URL');
            return;
        }

        $('#btn-shorten').prop('disabled', true).text('Проверяю...');
        $('#error-block').addClass('d-none');
        $('#result-block').addClass('d-none');

        $.ajax({
            url: createUrl,
            method: 'POST',
            data: { url: url },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#short-url').val(response.short_url);
                    $('#qr-image').attr('src', response.qr);
                    $('#result-block').removeClass('d-none');
                    $('#error-block').addClass('d-none');
                } else {
                    showError(response.message);
                }
            },
            error: function() {
                showError('Произошла ошибка при обращении к серверу');
            },
            complete: function() {
                $('#btn-shorten').prop('disabled', false).text('OK');
            }
        });
    }

    function showError(msg) {
        $('#error-block').text(msg).removeClass('d-none');
        $('#result-block').addClass('d-none');
    }

    $('#btn-shorten').on('click', shortenUrl);

    $('#url-input').on('keypress', function(e) {
        if (e.which === 13) shortenUrl();
    });

    $('#btn-copy').on('click', function() {
        var input = document.getElementById('short-url');
        input.select();
        document.execCommand('copy');
        $('#copy-ok').fadeIn().delay(1500).fadeOut();
    });
});
JS;

$this->registerJs($js);
?>
