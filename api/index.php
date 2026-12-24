<?php

// Pastikan direktori view terkompilasi di /tmp tersedia pada lingkungan serverless Vercel
if (! is_dir('/tmp/views')) {
    @mkdir('/tmp/views', 0755, true);
}

require __DIR__.'/../public/index.php';
