<?php

use Illuminate\Support\Str;


    function generateProductCode()
    {
        $year = date('Y'); // current year
        $randomNumber = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT); // 0001 - 9999

        return "PRD-{$year}-{$randomNumber}";
    }

