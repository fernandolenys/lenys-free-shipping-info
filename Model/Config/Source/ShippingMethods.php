<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Lenys\FreeShippingInfo\Model\Config\Source;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Data\OptionSourceInterface;
use Magento\Shipping\Model\Config\Source\Allmethods;
use Magento\Store\Model\ScopeInterface;

/**
 * Shipping methods of the carriers enabled in the configuration scope being edited, grouped by carrier
 */
class ShippingMethods implements OptionSourceInterface
{
    /**
     * @var Allmethods
     */
    private $allMethods;

    /**
     * @var ScopeConfigInterface
     */
    private $scopeConfig;

    /**
     * @var RequestInterface
     */
    private $request;

    /**
     * @param Allmethods $allMethods
     * @param ScopeConfigInterface $scopeConfig
     * @param RequestInterface $request
     */
    public function __construct(
        Allmethods $allMethods,
        ScopeConfigInterface $scopeConfig,
        RequestInterface $request
    ) {
        $this->allMethods = $allMethods;
        $this->scopeConfig = $scopeConfig;
        $this->request = $request;
    }

    /**
     * @inheritdoc
     */
    public function toOptionArray()
    {
        [$scope, $scopeCode] = $this->getEditedScope();

        $options = [];
        // The core "active only" flag always checks the default scope, so the carriers are filtered here
        foreach ($this->allMethods->toOptionArray() as $carrierCode => $option) {
            if (!empty($option['value'])
                && $this->scopeConfig->isSetFlag('carriers/' . $carrierCode . '/active', $scope, $scopeCode)
            ) {
                $options[] = $option;
            }
        }

        return $options;
    }

    /**
     * Scope selected in Stores > Configuration
     *
     * @return array [scope type, scope code]
     */
    private function getEditedScope(): array
    {
        if ($store = $this->request->getParam('store')) {
            return [ScopeInterface::SCOPE_STORE, $store];
        }
        if ($website = $this->request->getParam('website')) {
            return [ScopeInterface::SCOPE_WEBSITE, $website];
        }

        return [ScopeConfigInterface::SCOPE_TYPE_DEFAULT, null];
    }
}
