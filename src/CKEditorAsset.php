<?php
namespace lmprati\yii2_ckeditor5;

use yii\web\AssetBundle;

class CKEditorAsset extends AssetBundle
{
    public $sourcePath = '@vendor/lmprati/yii2-ckeditor5/assets/ckeditor5';
    public $css = [
        'ckeditor5.css',
    ];
    public $js = [
        'ckeditor5.umd.js',
    ];
    public $depends = [
        'yii\web\JqueryAsset',
        'yii\bootstrap5\BootstrapAsset',
    ];
    public $publishOptions = [
        'forceCopy' => YII_DEBUG, // Copy assets in debug mode
        'linkAssets' => !YII_DEBUG, // Symlink in production
    ];
}
?>
