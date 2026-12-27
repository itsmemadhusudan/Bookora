<?php
require 'includes/bootstrap.php';
$q = trim($_GET['q'] ?? '');
redirect('bookingpage.php?q=' . urlencode($q));
