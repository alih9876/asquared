<?php

namespace Botble\RealEstate\Enums;

use Botble\Base\Supports\Enum;
use Html;

/**
 * @method static PropertyTypeEnum SALE()
 * @method static PropertyTypeEnum RENT()
 */
class PropertyTypeEnum extends Enum
{
    public const SALE = 'sale';
    public const RENT = 'rent';
    public const BUY = 'buy';
    public const COMM_RENT = 'commercial rent';
    public const COMM_BUY = 'commercial buy';

    /**
     * @var string
     */
    public static $langPath = 'plugins/real-estate::property.types';

    /**
     * @return string
     */
    public function toHtml()
    {
        switch ($this->value) {
           /* case self::SALE:
                return Html::tag('span', self::SALE()->label(), ['class' => 'label-success status-label'])
                    ->toHtml();*/
            case self::BUY:
                return Html::tag('span', self::BUY()->label(), ['class' => 'label-success status-label'])
                    ->toHtml();
            case self::COMM_BUY:
                return Html::tag('span', self::COMM_BUY()->label(), ['class' => 'label-success status-label'])
                    ->toHtml();
            case self::COMM_RENT:
                return Html::tag('span', self::COMM_RENT()->label(), ['class' => 'label-success status-label'])
                    ->toHtml();
            case self::RENT:
                return Html::tag('span', self::RENT()->label(), ['class' => 'label-info status-label'])
                    ->toHtml();
            default:
                return null;
        }
    }
}
