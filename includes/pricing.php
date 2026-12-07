<?php

function calculatePrice($minutes) {

    $hourlyRate = 40;
    $halfHourRate = 20;
    $minuteRate = 0.67;

    $minutes = max(0, (int) $minutes);

    $hours = floor($minutes / 60);

    $remainingMinutes = $minutes % 60;

    $halfHours = floor($remainingMinutes / 30);

    $extraMinutes = $remainingMinutes % 30;

    $remainingAmount = ($halfHours * $halfHourRate)
                     + min($halfHourRate, $extraMinutes * $minuteRate);

    $totalAmount = ($hours * $hourlyRate)
                 + min($hourlyRate, $remainingAmount);

    return $totalAmount;
}

?>