<?php
require __DIR__.'/config/koneksi.php';
pindah($uid ? 'pages/dashboard.php' : 'auth/login.php');
