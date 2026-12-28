<?php

// Ensure writable compiled views directory on Vercel serverless runtime
if (! is_dir('/tmp/views')) {
    @mkdir('/tmp/views', 0755, true);
}

require __DIR__ . '/../public/index.php';
