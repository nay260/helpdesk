
<?php
require_once __DIR__ . '/../src/Ticket.php';



 

  $ticket1 = new Ticket(
  1,
  "ordinateur ne démarre plus",
  "pending",
  "haute",
  "pending",
  );

 $ticket2 = new Ticket(
  2,
 "Impossible d'accéder a la messagerie",
 "Je n'arrive plus à ouvrir mes e-mails",
 "basse",
 "pending",
  );

   $ticket3 = new Ticket(
  3,
 "Problème imprimante",
 "elle fonctionne r",
 "basse",
 "pending",
  );

$ticket3->display();
$ticket3->changeTitle("Imprimante hors service");
$ticket3->changePriority("haute");
$ticket3->close();
$ticket3->display();
$ticket3->changeTitle("imprimante non ");
$ticket3->changePriority("critique");

 echo $ticket1->title;
 echo $ticket2->title;
 echo $ticket3->title;
 
?>
