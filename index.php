<!-- SELFWORK -->

<?php

// $users = [
//   ['name' => 'Davide', 'surname' => 'Cariola', 'gender' => 'NB'],
// ];

// "Buongiorno, Sig. Nome Cognome"



$users = [
  ['name' => 'Davide', 'surname' => 'Cariola', 'gender' => 'NB'],  
  ['name' => 'Anna', 'surname' => 'Rossi', 'gender' => 'F'],
  ['name' => 'Francesco', 'surname' => 'Viccica', 'gender' => 'M'],
];

foreach ($users as $user) {
  if ($user['gender'] === 'NB') {
    echo "Buongiorno, Sig. " . $user['name'] . " " . $user['surname'] . "\n"; 
    } elseif($user['gender'] === 'F') {
      echo "Buongiorno, Sig.ra " . $user['name'] . " " . $user['surname'] . "\n"; 
    } elseif($user['gender'] === 'M') {
      echo "Buongiorno, Sig. " . $user['name'] . " " . $user['surname'] . "\n"; 
    } ;
};


