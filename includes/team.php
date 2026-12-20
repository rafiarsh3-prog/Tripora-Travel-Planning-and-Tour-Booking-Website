
<?php

$adminTeam = array(
    array(
        'name' => 'Ariful Islam Nabil',
        'id' => 'Student ID: 23-53782-3'
    )
);

$travelerTeam = array(
    array(
       'name' => 'Md Arshadul Alam Rafi',
        'id' => 'Student ID: 23-53918-3'
    )
);

$hotelManagerTeam = array(
    array(
        'name' => 'Ariful Islam Nabil',
        'id' => 'Student ID: 23-53782-3'
    )
);

$tourGuideTeam = array(
    array(
        'name' => 'Md Arshadul Alam Rafi',
        'id' => 'Student ID: 23-53918-3'
    )
);

$transportProviderTeam = array(
    array(
        'name' => 'Ariful Islam Nabil',
        'id' => 'Student ID: 23-53782-3'
    )
);



$currentRole = $_SESSION['view']['role'] ?? '';

if ($currentRole === 'Administrator') {
    $team = $adminTeam;

} elseif ($currentRole === 'Traveler') {
    $team = $travelerTeam;

} elseif ($currentRole === 'Hotel Manager') {
    $team = $hotelManagerTeam;

} elseif ($currentRole === 'Tour Guide') {
    $team = $tourGuideTeam;

} elseif ($currentRole === 'Transport Provider') {
    $team = $transportProviderTeam;

} else {
    $team = $travelerTeam;
}
