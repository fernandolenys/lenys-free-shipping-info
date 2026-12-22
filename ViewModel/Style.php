<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Lenys\FreeShippingInfo\ViewModel;

use Lenys\FreeShippingInfo\Helper\Data as Helper;
use Magento\Framework\View\Element\Block\ArgumentInterface;

/**
 * Builds the CSS that applies the admin style colors to the free shipping message
 */
class Style implements ArgumentInterface
{
    /**
     * @var Helper
     */
    private $helper;

    /**
     * @param Helper $helper
     */
    public function __construct(Helper $helper)
    {
        $this->helper = $helper;
    }

    /**
     * CSS declaring the color variables, or an empty string when the module is disabled or no color is set
     *
     * @return string
     */
    public function getCss()
    {
        if (!$this->helper->isModuleEnabled()) {
            return '';
        }

        $declarations = '';
        foreach ($this->helper->getStyleVariables() as $variable => $color) {
            $declarations .= $variable . ':' . $color . ';';
        }

        return $declarations !== '' ? '#free_shipping_message{' . $declarations . '}' : '';
    }
}
