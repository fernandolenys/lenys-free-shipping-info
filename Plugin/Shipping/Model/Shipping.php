<?php

namespace Lenys\FreeShippingInfo\Plugin\Shipping\Model;

use Lenys\FreeShippingInfo\Helper\Data as Helper;
use Magento\Checkout\Model\Cart;

class Shipping{

    protected $cart;
    protected $helper;

    public function __construct(Cart $cart, Helper $helper)
    {
        $this->cart = $cart;
        $this->helper = $helper;
    }

    public function afterCollectRates(
        \Magento\Shipping\Model\Shipping $subject,
        $result
    ) {

        if($this->helper->isModuleEnabled() && $this->helper->isEnabled()){
            $quote = $this->cart->getQuote();
            if(!$quote) return $result;
            $subtotal = $quote->getData("subtotal");
            if( $subtotal >= $this->helper->getAmount()){
                $freeMethods = $this->helper->getFreeShippingMethods();
                foreach ($result->getResult()->getAllRates() as $rate) {
                    $code = $rate->getCarrier() . '_' . $rate->getMethod();
                    // No method selected in the admin: all methods are free
                    if (!$freeMethods || in_array($code, $freeMethods, true)) {
                        $rate->setPrice(0);
                    }
                }
            }
        }

        return $result;
    }
}