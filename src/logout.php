<?php

// mulai session
session_start();

// hilangkan seluruh session
session_unset();

// hancurkan sessionnya
session_destroy();

echo "
<script>
    alert('logout berhasil');
    window.location.href = 'login.php';
</script>
";