<?php

/**
 * 现代、极简 Typecho 主题模板，由 ESTO 发行。<br>主题发行网站：<a href="https://es4t.oevon.com/?index=a332a15d32da" target="_blank">点击前往</a>。
 *
 * @package <span style="font-size: 1.6rem;">见字</span>
 * @author ESTO
 * @version 0.1.0
 * @link https://es4t.oevon.com/?index=a332a15d32da
 */

if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
?>

<div class="post">
    <div class="row">
        <h3>最新消息</h3>
        <?php while ($this->next()): ?>
            <div class="col-sm-12 col-md-<?php $this->fields->col() ?>" style="display: flex; flex-direction: column;">
                <?php if ($this->fields->card_type == 'ImageOverlays'): ?>
                    <article class="card post-card" data-url="<?php $this->permalink() ?>">
                        <img src="<?php $this->fields->cover_image() ?>" class="card-img" alt="...">
                        <div class="card-img-overlay p-4 text-white">
                            <div class="overlay-content">
                                <h5 class="card-title fw-bold"><?php $this->title() ?></h5>
                                <p class="card-text mt-3 text-white"><?php $this->date('F j, Y'); ?></p>
                            </div>
                        </div>
                    </article>
                <?php else: ?>
                    <article class="post-card" data-url="<?php $this->permalink() ?>">
                        <img src="<?php $this->fields->cover_image() ?>" class="card-img-top" alt="...">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold"><?php $this->title() ?></h5>
                            <p class="card-text mt-3 text-secondary"><?php $this->date('F j, Y'); ?></p>
                        </div>
                    </article>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>
    <?php $this->pageNav('上一页', '下一页', 10); ?><div class="price my-5 text-center">
</div><!-- end #main-->


<script>
    document.addEventListener('DOMContentLoaded', () => {
        const postCards = document.querySelectorAll('.post-card');

        postCards.forEach(postCard => {
            postCard.addEventListener('click', () => {
                const url = postCard.getAttribute('data-url');
                if (url) {
                    window.location.href = url;
                }
            });
        });
    });
</script>

<?php $this->need('footer.php'); ?>