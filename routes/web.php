<?php

/*
| Route WEB Lara's Melon Hidroponik.
| Setiap anggota menaruh route fiturnya di file sendiri di folder routes/web/
| (01-manajemen-user.php, 02-monitoring-dashboard.php, dst.), jadi tidak ada bentrok (conflict) saat merge.
| File ini cukup memuat semua file tersebut secara berurutan.
*/
foreach (glob(__DIR__.'/web/*.php') as $file) {
    require $file;
}
