<?php
declare(strict_types=1);
namespace TCM\SmartHyvaTheme\Model\Config\Source;
use Magento\Framework\Data\OptionSourceInterface;
class ButtonCornerStyle implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => 'sharp', 'label' => __('Sharp')],
            ['value' => 'rounded', 'label' => __('Rounded')],
            ['value' => 'pill', 'label' => __('Pill')],
        ];
    }
}
