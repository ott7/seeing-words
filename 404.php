<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>

<div class="d-flex justify-content-center align-items-center text-center" style="min-height: 70vh;">

    <div class="error-page">
        <h2 class="fw-bold">404 - <?php _e('页面不存在'); ?></h2>
        <p>您所搜寻的页面不存在，<a href="/">返回首页</a>。</p>
    </div>

</div><!-- end #content-->
<?php $this->need('footer.php'); ?>
