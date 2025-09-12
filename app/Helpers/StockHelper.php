<?php

namespace App\Helpers;

class StockHelper
{
    public static function bottleToPeg($opStock, $relation)
    {
        $opStockBtl = floor($opStock);
        $opStockPeg = ($opStock - $opStockBtl) * 100;
        $opStockBtlPeg = $opStockPeg + $opStockBtl * $relation;
        return $opStockBtlPeg;
    }

    public static function pegToBottle($opStockBtlPeg, $relation)
    {
        $opStockBottle = floor($opStockBtlPeg / $relation);
        $opStockPeg = ($opStockBtlPeg - $opStockBottle * $relation) / 100;
        $opStock = $opStockBottle + $opStockPeg;
        return $opStock;
    }
}
