<?php

   namespace Tests\Feature;

   use Tests\TestCase;

   class ExampleTest extends TestCase
   {
       /**
        * Un test simple pour vérifier la route du catalogue.
        */
       public function test_le_catalogue_tshirts_retourne_un_succes(): void
       {
           $response = $this->get('/tshirts');

           // On vérifie que la page répond bien (Code HTTP 200)
           $response->assertStatus(200);
           
           // On vérifie que la réponse contient le bon texte
           $response->assertSee('Catalogue des T-shirts');
       }
   }