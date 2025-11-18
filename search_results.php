<?php

$searchMap = [
  "physical therapy" => "#physical-therapy",
  "yoga" => "#yoga",
  "meditation" => "#yoga",
  "ayurvedic therapy" => "#ayurveda",
  "massage" => "#massage",
  "nutrition" => "#nutrition",
  "aromatherapy" => "#aromatherapy",
  "acupuncture" => "#acupuncture",
  "reeza khan" => "#therapist-reeza",
  "kevin cullen" => "#therapist-kevin",
  "nilmini gunawardana" => "#therapist-nilmini",
  "widath amarakoon" => "#therapist-widath",
  "tharushi senanayaka" => "#therapist-tharushi",
  "nisansala perera" => "#therapist-nisansala",
  "sahan jayawardena" => "#therapist-sahan"
];


$query = isset($_GET['query']) ? strtolower(trim($_GET['query'])) : '';


$redirectUrl = 'servicespage.html';


foreach ($searchMap as $keyword => $anchor) {
  if (strpos($query, $keyword) !== false) {
    $redirectUrl .= $anchor;
    break;
  }
}


header("Location: $redirectUrl");
exit;
?>
