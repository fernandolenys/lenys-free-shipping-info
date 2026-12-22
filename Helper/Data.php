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
    

    public function getFreeShippingType(){
        
        $config_path = "lenys_freeshipping/message/free_shipping_type";
        try {
            return (int) $this->scopeConfig->getValue($config_path, ScopeInterface::SCOPE_STORE); // From store view
        } catch (\Exception $e) {
            return false;
        }
    }

    
}
