<?php
$formatter = new IntlDateFormatter(
    'fr_BE', // ou 'fr_FR'
    IntlDateFormatter::FULL,
    IntlDateFormatter::SHORT
);

function format_date($date)
{
    global $formatter;
    return $formatter->format(new DateTime($date));
}