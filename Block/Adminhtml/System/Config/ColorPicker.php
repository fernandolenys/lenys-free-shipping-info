<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Lenys\FreeShippingInfo\Block\Adminhtml\System\Config;

use Magento\Config\Block\System\Config\Form\Field;
use Magento\Backend\Block\Template\Context;
use Magento\Framework\Data\Form\Element\AbstractElement;
use Magento\Framework\View\Helper\SecureHtmlRenderer;

/**
 * Text field with the Spectrum color picker shipped with Magento (lib/web/jquery/spectrum)
 */
class ColorPicker extends Field
{
    /**
     * @var SecureHtmlRenderer
     */
    private $scriptRenderer;

    /**
     * @param Context $context
     * @param SecureHtmlRenderer $scriptRenderer
     * @param array $data
     */
    public function __construct(
        Context $context,
        SecureHtmlRenderer $scriptRenderer,
        array $data = []
    ) {
        $this->scriptRenderer = $scriptRenderer;
        parent::__construct($context, $data, $scriptRenderer);
    }

    /**
     * @inheritdoc
     */
    protected function _getElementHtml(AbstractElement $element)
    {
        $html = parent::_getElementHtml($element);
        $id = $this->escapeJs($element->getHtmlId());

        $script = <<<JS
require(['jquery', 'tinycolor', 'spectrum'], function ($, tinycolor) {
    window.tinycolor = window.tinycolor || tinycolor;
    var input = $('#{$id}');
    input.spectrum({
        preferredFormat: 'hex',
        showInput: true,
        allowEmpty: true,
        showButtons: false,
        move: function (color) {
            input.val(color ? color.toHexString() : '').trigger('change');
        },
        change: function (color) {
            input.val(color ? color.toHexString() : '').trigger('change');
        }
    });
    input.on('keyup', function () {
        input.spectrum('set', input.val());
    });
});
JS;

        return $html . $this->scriptRenderer->renderTag('script', [], $script, false);
    }
}
