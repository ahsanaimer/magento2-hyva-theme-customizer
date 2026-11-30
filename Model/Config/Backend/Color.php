<?php

declare(strict_types=1);

namespace TCM\SmartHyvaTheme\Model\Config\Backend;

use Magento\Framework\App\Config\Value;
use Magento\Framework\Exception\LocalizedException;

class Color extends Value
{
    // Keep values CSS-safe before they are stored for use in the storefront stylesheet.
    public function beforeSave(): static
    {
        $value = $this->getValue();
        if (
            $value !== null
            && $value !== ''
            && (!is_string($value) || !preg_match('/^#[0-9a-fA-F]{6}$/', $value))
        ) {
            throw new LocalizedException(
                __('Please enter a valid six-digit hex color, for example #FFFFFF.')
            );
        }

        return parent::beforeSave();
    }
}
