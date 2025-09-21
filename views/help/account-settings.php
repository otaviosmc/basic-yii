<?php

use yii\helpers\Html;

$this->title = "Account Settings";
$this->params['breadcrumbs'][] = ['label' => 'Help center', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="account-settings">
    <h1><?= Html::encode($this->title); ?></h1>

    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas eleifend sit amet lacus sed pretium. Fusce ac facilisis nisi. Vivamus ac purus eget diam gravida congue ac nec orci. Mauris in molestie eros, vitae laoreet nisi. Sed euismod justo ut mauris volutpat cursus. Nullam nisl nibh, pellentesque eget venenatis quis, interdum id enim. Morbi quis gravida purus. Mauris eu sodales justo. Nulla facilisi. Fusce suscipit odio congue, bibendum erat quis, vulputate velit. Nulla suscipit velit vel vehicula ultricies. Quisque mollis tortor eget velit rutrum, eu convallis magna tincidunt. Sed eget quam vel lectus malesuada dapibus eget ac leo. Nullam iaculis imperdiet augue ut pharetra. Vivamus sed sagittis dolor.</p>

    <?= Html::a('Help Center', ['help/index'])?>
</div>