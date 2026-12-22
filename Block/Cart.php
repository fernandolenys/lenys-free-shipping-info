<?php

/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Lenys\FreeShippingInfo\Block;

use Lenys\FreeShippingInfo\Helper\Data as Helper;

class Cart extends \Magento\Framework\View\Element\Template
{

    protected $cart;
    public  $helper;
    protected $scopeConfig;


    /**
     * Constructor
     *
     * @param \Magento\Framework\View\Element\Template\Context  $context
     * @param array $data
     */
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Checkout\Model\Cart $cart,
        Helper $helper,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Framework\Pricing\PriceCurrencyInterface $priceCurrency,
        array $data = []
    ) {
        $this->cart = $cart;
        $this->helper = $helper;
        $this->scopeConfig = $scopeConfig;
        $this->priceCurrency = $priceCurrency;
        parent::__construct($context, $data);
    }



    /**
     * @return bool
     */
    public function isEnabled()
    {
        return $this->helper->isModuleEnabled() && $this->helper->isEnabled();
    }

    /**
     * @return bool
     */
    public function isModuleEnabled()
    {
        return $this->helper->isModuleEnabled();
    }

    /**
     * @return string
     */
    public function getMessageTemplate()
    {
        $free_shipping_by = $this->helper->getFreeShippingType();
        
        $message = $this->helper->getMessage();
        if($message == null){
            $message = __("$%s.2f more and you get free shipping")->render();
        }
        return $message;
    }

    /**
     * @return string
     */
    public function getMessage()
    {
        

        $free_shipping_by = $this->scopeConfig->getValue(
            'lenys_freeshipping/message/free_shipping_type',
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE,
        );

        $min_total = $this->scopeConfig->getValue(
            'lenys_freeshipping/message/grand_total',
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE,
        );

        $min_total = floatval($min_total);

        if($free_shipping_by == '1'){
            return $this->helper->getMessage();
        }elseif($free_shipping_by == '2'){
            $grand_total = $this->cart->getQuote()->getData("subtotal");
            
            
            $items = $this->cart->getQuote()->getItems();
            
            if($grand_total < $min_total){
                $formatted_price = $this->priceCurrency->format($min_total - $grand_total, false);
                $message = $this->getMessageTemplate();
                return  sprintf($message,$formatted_price);
            }
            
        }
        
        return '';
    }

    /**
     * @return bool
     */
    public function getQty()
    {

        $items = $this->cart->getQuote()->getItems();


        $totals=0;
        $grand_total = 0;
        $free_shipping_by = $this->scopeConfig->getValue(
            'lenys_freeshipping/message/free_shipping_type',
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE,
        );

        $min_total = $this->scopeConfig->getValue(
            'lenys_freeshipping/message/grand_total',
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE,
        );
        $min_total = floatval($min_total);

        if($items == null){
            $items = array();
        }
        $grand_total = $this->cart->getQuote()->getData("subtotal");
        foreach($items as $item) {
            $product = $item->getProduct();
            $value = $product->getResource()->getAttributeRawValue($product->getId(),'is_accessory',$product->getStoreId());
            if($value != '1'){
                $totals += $item->getQty();
            }
           
        }
        if($free_shipping_by == '1'){
            return ($totals <= $this->helper->getQty());
        }elseif($free_shipping_by == '2'){
            if($grand_total >= $min_total){
                return false;
            }else{
                return true;
            }
        }
        return false;
    }
}
