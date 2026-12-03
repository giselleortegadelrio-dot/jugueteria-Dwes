<?php

session_start();

$visitas = $_SESSION["visitas"] ?? 0;
$visitas++;
$_SESSION["visitas"] = $visitas;
echo "visitas=$visitas";