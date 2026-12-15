<?php

/*
| REST API Lara's Melon Hidroponik (prefix otomatis /api, respons JSON).
| Header wajib: Accept: application/json
| Endpoint terlindungi: Authorization: Bearer {token dari /api/login}
|
| Setiap anggota menaruh route API fiturnya di file sendiri di folder routes/api/.
*/
foreach (glob(__DIR__.'/api/*.php') as $file) {
    require $file;
}
