<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Lenys\FreeShippingInfo\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Cart page (checkout_cart_index) containers where the free shipping message block can be placed
 */
class CartPosition implements OptionSourceInterface
{
    /**
     * Default container (the one declared in view/frontend/layout/checkout_cart_index.xml)
     */
    public const DEFAULT_CONTAINER = 'checkout.cart.container';

    /**
     * container => [label, whether the message must be the first element of the container (before="-")]
     */
    public const POSITIONS = [
        'checkout.cart.container' => ['Cart content (checkout.cart.container)', false],
        'checkout.cart.form.before' => ['Above the cart items (checkout.cart.form.before)', true],
        'cart.summary' => ['Top of the cart summary (cart.summary)', true],
    ];

    /**
     * @inheritdoc
     */
    public function toOptionArray()
    {
        $options = [];
        foreach (self::POSITIONS as $container => [$label]) {
            $options[] = ['value' => $container, 'label' => __($label)];
        }

        return $options;
    }
}
