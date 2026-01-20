<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>

        </div><!-- end .row -->
    </div>
</div><!-- end #body -->

<footer class="footer" role="contentinfo">
    <?php if ($this->options->footerBasic): ?>
        <?php $this->options->footerBasic() ?>
    <?php endif; ?>
    <?php if ($this->options->icpCode): ?>
        ・<?php $this->options->icpCode() ?>
    <?php endif; ?>
    <?php if ($this->options->seCode): ?>
        ・<?php $this->options->seCode() ?>
    <?php endif; ?>
    <?php if ($this->options->copyright): ?>
        ・见字<sup>Beta</sup>
    <?php endif; ?>
</footer>

<?php $this->footer(); ?>
</body>
</html>