<?php

namespace App\Helpers;

class BusinessRules
{
    /**
     * Hitung estimasi waktu (BR-01)
     */
    public static function estimateTime($maxPreparationTime, $queueCount)
    {
        return $maxPreparationTime + ($queueCount * 5);
    }

    /**
     * Hitung poin reward (BR-04)
     */
    public static function calculatePoints($total)
    {
        return floor($total / 10000); // 1 poin per 10.000
    }

    /**
     * Cek apakah poin bisa digunakan (maksimal = total/100)
     */
    public static function maxPointUsage($total)
    {
        return floor($total / 100);
    }
}
