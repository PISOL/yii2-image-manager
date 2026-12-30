<?php
namespace pisol\imagemanager\assets;
use yii\web\AssetBundle;

/**
 * ImageManagerModuleAsset.
 */
class ImageManagerModuleAsset extends AssetBundle
{
    public $sourcePath = '@vendor/pisol/yii2-image-manager/assets/source';
    public $css = [
		'css/cropper.min.css',
		'css/imagemngr-module.css',
    ];
    public $js = [
        'js/cropper.min.js',
		'js/imagemngr-module.js',
    ];
    public $depends = [
		'yii\web\JqueryAsset',
        'yii\bootstrap4\BootstrapPluginAsset',
    ];
}
