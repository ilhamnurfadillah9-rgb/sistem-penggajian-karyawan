<?php

return [
    // Tarif potongan BPJS (1% = 0.01). Dapat diubah per lingkungan lewat .env
    'tarif_bpjs' => (float) env('PAYROLL_TARIF_BPJS', 0.01),
];