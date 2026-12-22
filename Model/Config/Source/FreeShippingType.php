<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Lenys\FreeShippingInfo\Model\Config\Source;

class FreeShippingType implements \Magento\Framework\Option\ArrayInterface
{

    public function toOptionArray()
    {
        return [['value' => '1', 'label' => __('Quantity')],['value' => '2', 'label' => __('Price')]];
    }

    public function toArray()
    {
        return ['Quantity' => __('Quantity'),'Price' => __('Price')];
    }
}

