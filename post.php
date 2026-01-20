<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>

<div class="post">
    <p class="my-3 text-secondary"><?php $this->date('F j, Y'); ?></p>
    <h1 class="fw-bold mb-5"><?php $this->title() ?></h1>
    <div class="post-content">
        <?php $this->content(); ?>
    </div>
    <p itemprop="keywords" class="my-5">
        <span class="tag"><?php $this->tags(', ', true, '暂无标签'); ?></span>
    </p>

    <?php $this->need('comments.php'); ?>

    <ul class="post-near">
        <li>
            <span class="text-secondary">下一篇</span>
            <p class="fs-4 mt-3"><?php $this->thePrev('%s', '无'); ?></p>
        </li>
        <li>
            <span class="text-secondary">上一篇</span>
            <p class="fs-4 mt-3"><?php $this->theNext('%s', '无'); ?></p>
        </li>
    </ul>
</div><!-- end #main-->

<?php //$this->need('sidebar.php'); ?>
<?php $this->need('footer.php'); ?>
