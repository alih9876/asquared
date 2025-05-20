<?php

use Botble\RealEstate\Facades\CurrencyFacade;
use Botble\RealEstate\Repositories\Interfaces\CurrencyInterface;
use Botble\RealEstate\Models\Currency;
use Botble\RealEstate\Models\Category;
use Botble\RealEstate\Models\Property;
use Botble\RealEstate\Supports\CurrencySupport;
use Illuminate\Support\Collection;

if (!function_exists('format_price')) {
    /**
     * @param int $price
     * @param Currency|null $currency
     * @param bool $withoutCurrency
     * @param bool $useSymbol
     * @return string
     */
    function format_price($price, $currency = null, $withoutCurrency = false, $useSymbol = true): string
    {
        if (!$currency) {
            $currency = get_application_currency();
        } elseif ($currency != null && !($currency instanceof Currency)) {
            $currency = app(CurrencyInterface::class)->getFirstBy(['currencies.id' => $currency]);
        }
        if (!$currency) {
            return human_price_text($price, $currency);
        }

        if ($useSymbol && $currency->is_prefix_symbol) {
            return $currency->symbol .' '. human_price_text($price, $currency);
        }

        if ($withoutCurrency) {
            return human_price_text($price, $currency);
        }

        return human_price_text($price, $currency, ($useSymbol ? $currency->symbol : $currency->title));
    }
}

if (!function_exists('human_price_text')) {
    /**
     * @param int $price
     * @param $currency
     * @param string $priceUnit
     * @return string
     */
    function human_price_text($price, $currency, $priceUnit = ''): string
    {
        $numberAfterDot = ($currency instanceof Currency) ? $currency->decimals : 0;
        $ptrue = false;
        if ($price >= 1000000 && $price < 1000000000) {
            $price = $price / 1000000;
            $numberAfterDot = 2;
            $priceUnit = __('M') . ' ' . $priceUnit;
            $ptrue = true;
        }

        if ($price >= 1000000000) {
            // exit;
            $price = round($price / 1000000000, 2);
            $numberAfterDot = 2;
            $priceUnit = __('B') . ' ' . $priceUnit;
            $ptrue = true;
        }

        if (is_numeric($price)) {
            $price = preg_replace('/[^0-9,.]/s', '', $price);
        }

        // var_dump($ptrue);
        if($ptrue){
            // echo $price;
            $price = bcdiv($price, 1, 2);
        }
        else
            $price = number_format($price, $numberAfterDot, '.', ',');

        return $price . ($priceUnit ? ' ' . $priceUnit : '');
    }
}

if (!function_exists('cms_currency')) {
    /**
     * @return CurrencySupport
     */
    function cms_currency()
    {
        return CurrencyFacade::getFacadeRoot();
    }
}

if (!function_exists('get_all_currencies')) {
    /**
     * @return Collection
     */
    function get_all_currencies()
    {
        return app(CurrencyInterface::class)->getAllCurrencies();
    }
}

if (!function_exists('get_application_currency')) {
    /**
     * @return Currency|null
     */
    function get_application_currency()
    {
        return cms_currency()->getApplicationCurrency();
    }
}

if (!function_exists('get_application_currency_id')) {
    /**
     * @return int|null
     */
    function get_application_currency_id()
    {
        $currency = cms_currency()->getApplicationCurrency();
        return $currency ? $currency->id : null;
    }
}


if (!function_exists('get_cat_id')) {
    /**
     * @return int|null
     */
    function get_cat_id($cat)
    {
        $currency = Category::Where('name',$cat)->first();
        // echo $currency->name;
        return $currency ? $currency->id : null;
    }
}


if (!function_exists('check_property_reference')) {
    function check_property_reference($property_id = null, $property_ref_no = null)
    {
        $exists = Property::where('id',$property_id)->first();
        if($exists){
            return 1;
        }
        else{
            if($property_ref_no != null){
                $exists = Property::where('Property_Ref_No',$property_ref_no)->first();
                if($exists){
                    return 1;
                }
                else{
                    return 0;
                }
            }
            else{
                return 0;
            }
        }
    }
}


