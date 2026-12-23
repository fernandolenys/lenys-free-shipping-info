<?php

/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Lenys\FreeShippingInfo\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

class Data extends AbstractHelper
{

    /**
     * @param \Magento\Framework\App\Helper\Context $context
     */
    public function __construct(
        \Magento\Framework\App\Helper\Context $context
    ) {
        parent::__construct($context);
    }

    /**
     * Module master switch (Stores > Configuration > Lenys > Free Shipping Message > Enable)
     *
     * @return bool
     */
    public function isModuleEnabled()
    {
        return $this->scopeConfig->isSetFlag('lenys_freeshipping/message/enabled', ScopeInterface::SCOPE_STORE);
    }

    /**
     * Style colors (Stores > Configuration > Lenys > Free Shipping Message > Style), as CSS custom properties.
     * Only valid hex colors are returned, so the values are safe to print in a <style> tag.
     *
     * @return array<string, string> CSS variable name => color
     */
    public function getStyleVariables()
    {
        $map = [
            '--lenys-fsi-text-color' => 'text_color',
            '--lenys-fsi-bar-color' => 'bar_color',
            '--lenys-fsi-bar-bg' => 'bar_background_color',
        ];

        $variables = [];
        foreach ($map as $variable => $field) {
            $color = trim((string)$this->scopeConfig->getValue(
                'lenys_freeshipping/style/' . $field,
                ScopeInterface::SCOPE_STORE
            ));
            if (preg_match(\Lenys\FreeShippingInfo\Model\Config\Backend\Color::PATTERN, $color)) {
                $variables[$variable] = $color;
            }
        }

        return $variables;
    }

    /**
     * Cart page container for the free shipping message (Cart > Position)
     *
     * @return string
     */
    public function getCartPosition()
    {
        $position = (string)$this->scopeConfig->getValue('lenys_freeshipping/cart/position', ScopeInterface::SCOPE_STORE);

        return $position !== '' ? $position : \Lenys\FreeShippingInfo\Model\Config\Source\CartPosition::DEFAULT_CONTAINER;
    }

    /**
     * "Show in cart" setting
     *
     * @return bool
     */
    public function isEnabled()
    {
        $config_path = "lenys_freeshipping/message/show_in_cart";
        try {
            return $this->scopeConfig->getValue($config_path, ScopeInterface::SCOPE_STORE); // From store view
        } catch (\Exception $e) {
            return false;
        }
    }


    public function getMessage()
    {
        $config_path = "lenys_freeshipping/message/message";
        try {
            return $this->scopeConfig->getValue($config_path, ScopeInterface::SCOPE_STORE); // From store view
        } catch (\Exception $e) {
            return false;
        }
    }

    public function getQty()
    {
        $config_path = "lenys_freeshipping/message/qty";
        try {
            return (int) $this->scopeConfig->getValue($config_path, ScopeInterface::SCOPE_STORE); // From store view
        } catch (\Exception $e) {
            return false;
        }
    }

    public function getAmount(){

        $config_path = "lenys_freeshipping/message/grand_total";
        try {
            return (int) $this->scopeConfig->getValue($config_path, ScopeInterface::SCOPE_STORE); // From store view
        } catch (\Exception $e) {
            return false;
        }
    }
    

    /**
     * Shipping methods that become free when the minimum amount is reached ("carrier_method" codes)
     *
     * @return string[] empty when no method is selected, meaning all methods
     */
    public function getFreeShippingMethods(): array
    {
        $methods = (string)$this->scopeConfig->getValue(
            'lenys_freeshipping/message/free_shipping_methods',
            ScopeInterface::SCOPE_STORE
        );

        return array_values(array_filter(array_map('trim', explode(',', $methods)), 'strlen'));
    }

    public function getFreeShippingType(){
        
        $config_path = "lenys_freeshipping/message/free_shipping_type";
        try {
            return (int) $this->scopeConfig->getValue($config_path, ScopeInterface::SCOPE_STORE); // From store view
        } catch (\Exception $e) {
            return false;
        }
    }

    
}
