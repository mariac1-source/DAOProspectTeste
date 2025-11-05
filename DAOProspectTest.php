<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/DAOProspect.php';

class DAOProspectTest extends TestCase {

   /** @test */
   public function testIncluirProspect() {
      $dao = new DAOProspect();

      $resultado = $dao->incluirProspect(
         "Maria Camargo",
         "maria.c1@aluno.ifsc.edu.br",
         "40028922",
         "facebook.com/mariaNéstor",
         "985029242"
      );

      $this->assertTrue($resultado);
   }

   /** @test */
   public function testBuscarProspect() {
      $dao = new DAOProspect();
      $prospects = $dao->buscarProspects("maria.c1@aluno.ifsc.edu.br");

      $this->assertEquals("Maria Camargo", $prospects[0]->getNome());
   }
}
?>
