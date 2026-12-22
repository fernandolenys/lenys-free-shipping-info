<?php
declare(strict_types=1);

namespace Lenys\FreeShippingInfo\Plugin\Checkout\Block;

use Magento\Checkout\Block\Onepage;
use Lenys\FreeShippingInfo\Helper\Data as Helper;

class OnepagePlugin
{
    public function __construct(private readonly Helper $helper) {}

    public function afterGetJsLayout(Onepage $subject, string $result): string
    {
        $jsLayout = json_decode($result, true);

        $type  = $this->helper->getFreeShippingType();
        $limit = $type == 1
            ? (float) $this->helper->getQty()
            : (float) $this->helper->getAmount();

        $path = ['components', 'checkout', 'children', 'free-shipping-message', 'config'];
        $node = &$jsLayout;
        foreach ($path as $key) {
            $node = &$node[$key];
        }

        $node['enabled']          = $this->helper->isModuleEnabled();
        $node['limit']            = $limit;
        $node['message_template'] = (string) ($this->helper->getMessage() ?? '');
        $node['free_shipping_by'] = $type;

        return (string) json_encode($jsLayout);
    }
}
