<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Lenys\FreeShippingInfo\Model\Config\Backend;

use Magento\Framework\App\Config\Value;
use Magento\Framework\Exception\LocalizedException;

/**
 * Validates a hex color (#rgb or #rrggbb) before saving. Empty means "use the default color".
 */
class Color extends Value
{
    public const PATTERN = '/^#([0-9a-f]{3}|[0-9a-f]{6})$/i';

    /**
     * @inheritdoc
     * @throws LocalizedException
     */
    public function beforeSave()
    {
        $value = trim((string)$this->getValue());

        if ($value !== '' && !preg_match(self::PATTERN, $value)) {
            throw new LocalizedException(
                __('"%1" is not a valid color. Use a hex color, e.g. #1979c3.', $value)
            );
        }

        $this->setValue(strtolower($value));

        return parent::beforeSave();
    }
}
