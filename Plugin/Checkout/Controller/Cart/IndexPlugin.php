<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Lenys\FreeShippingInfo\Plugin\Checkout\Controller\Cart;

use Lenys\FreeShippingInfo\Helper\Data as Helper;
use Lenys\FreeShippingInfo\Model\Config\Source\CartPosition;
use Magento\Checkout\Controller\Cart\Index;
use Magento\Framework\View\Result\Page;

/**
 * Moves the cart page free shipping message block to the container chosen in the admin (Cart > Position)
 *
 * The page returned by the controller already has the "default" and "checkout_cart_index" handles
 * (added by PageFactory::create()), so the layout can be built and changed here, before rendering.
 */
class IndexPlugin
{
    private const BLOCK_NAME = 'free.shipping.message';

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
     * @param Index $subject
     * @param mixed $result
     * @return mixed
     */
    public function afterExecute(Index $subject, $result)
    {
        if (!$result instanceof Page) {
            return $result;
        }

        $container = $this->helper->getCartPosition();
        if ($container === CartPosition::DEFAULT_CONTAINER || !isset(CartPosition::POSITIONS[$container])) {
            return $result;
        }

        $layout = $result->getLayout();
        if (!$layout->hasElement(self::BLOCK_NAME) || !$layout->hasElement($container)) {
            return $result;
        }

        $parent = $layout->getParentName(self::BLOCK_NAME);
        if ($parent) {
            $layout->unsetChild($parent, self::BLOCK_NAME);
        }
        $layout->setChild($container, self::BLOCK_NAME, self::BLOCK_NAME);

        // First element of the container, like before="-" in layout XML
        if (CartPosition::POSITIONS[$container][1]) {
            $layout->reorderChild($container, self::BLOCK_NAME, '-', false);
        }

        return $result;
    }
}
