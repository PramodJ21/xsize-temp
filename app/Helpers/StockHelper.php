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

    public static function bottleToAmount($Op_Stock, $Relation, $PurchaseRate)
    {
        $OpBottle = floor($Op_Stock);
        $OpAmountBtl = $OpBottle * $PurchaseRate;
        $OpPeg = ($Op_Stock - $OpBottle) * 100;
        $OpAmountPeg = ($OpPeg / $Relation) * $PurchaseRate;
        return number_format($OpAmountBtl + $OpAmountPeg, 2);
    }

    public static function toLiters($qty, $ml, $relation, $typeId)
    {
        if ($relation == 1) {
            return $qty * $ml;
        } else {
            $bottle = floor($qty);
            $peg = ($qty - $bottle) * 100;

            if ($typeId == 3) {
                return ($bottle * $ml) + ($peg * 30);
            } else {
                return ($bottle * $ml) + ($peg * 150);
            }
        }
    }




}
