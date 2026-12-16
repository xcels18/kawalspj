<?php

return [
    'pem_path' => env('ESIGN_PEM_PATH', 'storage/app/certs/inspektur.pem'),
    'passphrase' => env('ESIGN_PASSPHRASE', ''),
    'inspektur_nip' => env('INSPEKTUR_NIP', ''),
];
