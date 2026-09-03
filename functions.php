<?php

function cosmic_scale($sec) {
    if($sec < 0.0001) return "اندازه ی پلک زدن (0.0001 ثانیه) ";
    if($sec < 1) return "یک لحظه‌ی زودگذر (".number_format($sec, 4)." ثانیه)";
    if($sec < 60) return "نوشیدن یک قلوپ چایی (".floor($sec)." ثانیه)";
    if($sec < 3600) return "دیدن ی تبلیغات (".floor($sec/60)." دقیقه)";
    if($sec < 86400) return "ی روز بارونی تو خانه (".floor($sec/3600)." ساعت)";
    if($sec < 2592000) return "یک ماه گردش تو طبیعت (".floor($sec/86400)." روز)";
    if($sec < 31536000) return "ی فصل از سریاله زندگی (".floor($sec/86400)." روز)";
    if($sec < 315360000) return "سفر رفت و برگشت به مریخ (".floor($sec/31536000)." سال)";
    if($sec < 1e9) return "عصر حجر تا امروز (".number_format($sec/31536000, 0)." سال)";
    if($sec < 6.5e7) return "انقراض دایناسورها تا حالا (".number_format($sec/31536000, 0)." میلیون سال)";
    if($sec < 4.5e9) return "عمر کل زمین (".number_format($sec/31536000, 0)." میلیارد سال)";
    return "عمر کل جهان (۱۳.۸ میلیارد سال) و فراتر از آن";
}