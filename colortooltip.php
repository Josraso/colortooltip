<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

class Colortooltip extends Module
{
    public function __construct()
    {
        $this->name = 'colortooltip';
        $this->version = '1.1.0';
        $this->author = 'ChatGPT';
        $this->need_instance = 0;

        parent::__construct();

        $this->displayName = 'Color Tooltip';
        $this->description = 'Tooltip personalizado para las combinaciones de color.';
    }

    public function install()
    {
        return parent::install()
            && $this->registerHook('header')
            && Configuration::updateValue('COLORTOOLTIP_BG', '#ff4f7a')
            && Configuration::updateValue('COLORTOOLTIP_TEXT', '#ffffff');
    }

    public function uninstall()
    {
        return parent::uninstall()
            && Configuration::deleteByName('COLORTOOLTIP_BG')
            && Configuration::deleteByName('COLORTOOLTIP_TEXT');
    }

    public function hookHeader()
    {
        $this->context->controller->addCSS($this->_path . 'views/css/colortooltip.css');
        $this->context->controller->addJS($this->_path . 'views/js/colortooltip.js');

        // Inject custom CSS from settings
        $bg = Configuration::get('COLORTOOLTIP_BG');
        $text = Configuration::get('COLORTOOLTIP_TEXT');

        $customCss = "
            <style>
            .color-tooltip-custom {
                background: {$bg} !important;
                color: {$text} !important;
            }
            </style>
        ";

        return $customCss;
    }

    public function getContent()
    {
        if (Tools::isSubmit('submit_colortooltip')) {

            $bg = Tools::getValue('COLORTOOLTIP_BG');
            $text = Tools::getValue('COLORTOOLTIP_TEXT');

            Configuration::updateValue('COLORTOOLTIP_BG', $bg);
            Configuration::updateValue('COLORTOOLTIP_TEXT', $text);

            $this->context->controller->confirmations[] = 'Configuración guardada correctamente.';
        }

        $bg = Configuration::get('COLORTOOLTIP_BG');
        $text = Configuration::get('COLORTOOLTIP_TEXT');

        return '
        <form method="post">
            <div class="panel">
                <h3>Configuración de tooltips</h3>

                <label>Color de fondo</label>
                <input type="color" name="COLORTOOLTIP_BG" value="'.$bg.'" />

                <br><br>

                <label>Color del texto</label>
                <input type="color" name="COLORTOOLTIP_TEXT" value="'.$text.'" />

                <br><br>

                <button type="submit" name="submit_colortooltip" class="btn btn-primary">
                    Guardar
                </button>
            </div>
        </form>';
    }
}
