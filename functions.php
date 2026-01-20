<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

function themeConfig($form)
{
    $logoUrl = new \Typecho\Widget\Helper\Form\Element\Text(
        'logoUrl',
        null,
        null,
        _t('站点 LOGO'),
        _t('填写 LOGO URL 地址。')
    );
    $form->addInput($logoUrl);

    $logoUrlDark = new \Typecho\Widget\Helper\Form\Element\Text(
        'logoUrlDark',
        null,
        null,
        _t('深色模式站点 LOGO'),
        _t('填写 LOGO URL 地址。')
    );
    $form->addInput($logoUrlDark);

    $footerBasic = new \Typecho\Widget\Helper\Form\Element\Text(
        'footerBasic',
        null,
        null,
        _t('页脚基础信息'),
        _t('填写页脚基础信息，支持 html 代码。')
    );
    $form->addInput($footerBasic);

    $icpCode = new \Typecho\Widget\Helper\Form\Element\Text(
        'icpCode',
        null,
        null,
        _t('ICP 备案号'),
        _t('填写备案号，留空将不在网站底部显示。')
    );
    $form->addInput($icpCode);

    $icpCode = new \Typecho\Widget\Helper\Form\Element\Text(
        'seCode',
        null,
        null,
        _t('网安备案号'),
        _t('网安备案号，留空将不在网站底部显示。')
    );
    $form->addInput($icpCode);

    $copyright = new \Typecho\Widget\Helper\Form\Element\Text(
        'copyright',
        null,
        null,
        _t('主题版权'),
        _t('显示 "见字" 与 "ESTO" 版权。<br>由于 Typecho BUG，临时使用输入框代替 checkbox。若需去除版权，留空即可。')
    );
    $form->addInput($copyright);
}