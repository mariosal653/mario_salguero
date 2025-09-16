<?php
// Interfaz Personaje
interface Guerrero {
    public function getDescripcion();
    public function getArma();
}

// Clases concretas
class Mago implements Guerrero {
    public function getDescripcion() {
        return "Mago poderoso";
    }
    public function getArma() {
        return "sin armas";
    }
}

class GuerreroEspadachin implements Guerrero {
    public function getDescripcion() {
        return "Guerrero espadachín";
    }
    public function getArma() {
        return "sin armas";
    }
}

// Decorador base
abstract class ArmaDecorator implements Guerrero {
    protected $guerrero;

    public function __construct(Guerrero $guerrero) {
        $this->guerrero = $guerrero;
    }
}

// Decoradores concretos
class Espada extends ArmaDecorator {
    public function getDescripcion() {
        return $this->guerrero->getDescripcion() . " con espada";
    }
    public function getArma() {
        return "Espada afilada";
    }
}

class Arco extends ArmaDecorator {
    public function getDescripcion() {
        return $this->guerrero->getDescripcion() . " con arco";
    }
    public function getArma() {
        return "Arco largo";
    }
}

// Uso
$mago = new Mago();
$magoConArco = new Arco($mago);

$espadachin = new GuerreroEspadachin();
$espadachinConEspada = new Espada($espadachin);

echo $magoConArco->getDescripcion() . " - " . $magoConArco->getArma() . PHP_EOL;
echo $espadachinConEspada->getDescripcion() . " - " . $espadachinConEspada->getArma() . PHP_EOL;
