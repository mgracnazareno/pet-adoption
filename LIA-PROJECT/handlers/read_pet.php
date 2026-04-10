<?php
$requestCard = "SELECT * FROM pets ORDER BY id DESC";
$requestTable =  "SELECT * FROM pets ORDER BY  id DESC";
$requestModal = "SELECT * FROM pets";

$resultCard =$conn->query($requestCard);
$resultTable = $conn->query($requestTable);
$resultModals = $conn->query($requestModal);

// GET available pet count grouped by species
$speciesQuery = "SELECT species, COUNT(*) as count FROM pets WHERE status = 'available' GROUP BY species ";
$resultSpecies = $conn->query($speciesQuery);

