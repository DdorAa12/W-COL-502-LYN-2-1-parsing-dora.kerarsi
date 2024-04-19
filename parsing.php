<?php

$doc = new \DOMDocument();
$doc->loadHTMLFile("fiche_exemple_h2g2.html");
$title = $doc->getElementsByTagName("h2");
foreach($title as $t){
    print_r($t);
    file_put_contents('result.json',  json_encode($t->textContent));
}
// $date = $doc->getElementsByTAgName('span');
// foreach($date as $d){
//     print_r($d);
//     if (preg_match('/^(0[1-9]|[12][0-9]|3[01])-(0[1-9]|1[0-2])-(\d{4})$/', $d->textContent)){
//         echo 'yes';
//     };
// }


echo "Salut Paul, j'ai passer 3h à essayé de comprendre des warning que j'aurais pu ignorer oup's ....";