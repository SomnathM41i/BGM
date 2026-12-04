<?php
/**
 * Shared get_height() for partials that call it without defining it
 * (partnermatches.php, console/partnerprefrence.php).
 *
 * Prints (echoes) the height label for a height code 1–37, matching the
 * existing get_height() in advance_result.php / full_profile.php.
 * Guarded with function_exists(): pages that define their own get_height()
 * at top level keep using theirs.
 */
if (!function_exists('get_height')) {
    function get_height($strheight)
    {
        $code = (int) $strheight;
        if ($code < 1 || $code > 37) {
            return;
        }
        $feet   = 4 + intdiv($code - 1, 12);
        $inches = ($code - 1) % 12;
        echo $feet . 'Ft' . ($inches ? ' ' . $inches . ' inch' : '') . ' ';
    }
}
