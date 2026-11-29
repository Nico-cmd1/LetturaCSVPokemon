<?php

$file = fopen('pokemon.csv', 'r');

if (!$file) {
    die("Errore nell'apertura del file");
}


$intestazioni = fgetcsv($file, 0, ',');

$data = [];


while (($row = fgetcsv($file, 0, ',')) !== false) {
    
   
    if ($row[12] == 'True' || $row[12] == 'true' || $row[12] == '1') {
        $leggendario = true;
    } else {
        $leggendario = false;
    }

    
    $data[] = [
        '#'          => (int) $row[0],
        'Name'       => (string) $row[1],
        'Type 1'     => (string) $row[2],
        'Type 2'     => (string) $row[3],
        'Total'      => (int) $row[4],
        'HP'         => (int) $row[5],
        'Attack'     => (int) $row[6],
        'Defense'    => (int) $row[7],
        'Sp. Atk'    => (int) $row[8],
        'Sp. Def'    => (int) $row[9],
        'Speed'      => (int) $row[10],
        'Generation' => (int) $row[11],
        'Legendary'  => $leggendario,
    ];
}


fclose($file);

echo "<table border='1'>";

echo "<tr>";
for ($i = 0; $i < count($intestazioni); $i++) {
    echo "<th>" . $intestazioni[$i] . "</th>";
}
echo "</tr>";


for ($i = 0; $i < count($data); $i++) {
    echo "<tr>";
    echo "<td>" . $data[$i]['#'] . "</td>";
    echo "<td>" . $data[$i]['Name'] . "</td>";
    echo "<td>" . $data[$i]['Type 1'] . "</td>";
    echo "<td>" . $data[$i]['Type 2'] . "</td>";
    echo "<td>" . $data[$i]['Total'] . "</td>";
    echo "<td>" . $data[$i]['HP'] . "</td>";
    echo "<td>" . $data[$i]['Attack'] . "</td>";
    echo "<td>" . $data[$i]['Defense'] . "</td>";
    echo "<td>" . $data[$i]['Sp. Atk'] . "</td>";
    echo "<td>" . $data[$i]['Sp. Def'] . "</td>";
    echo "<td>" . $data[$i]['Speed'] . "</td>";
    echo "<td>" . $data[$i]['Generation'] . "</td>";
    
    if ($data[$i]['Legendary'] == true) {
        echo "<td>True</td>";
    } else {
        echo "<td>False</td>";
    }
    echo "</tr>";
}

echo "</table>";
?>