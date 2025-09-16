<?php
// Estrategia
interface OutputStrategy {
    public function mostrar($mensaje);
}

// Estrategias concretas
class ConsolaOutput implements OutputStrategy {
    public function mostrar($mensaje) {
        echo "Consola: " . $mensaje . PHP_EOL;
    }
}

class JsonOutput implements OutputStrategy {
    public function mostrar($mensaje) {
        echo json_encode(["mensaje" => $mensaje]) . PHP_EOL;
    }
}

class TxtOutput implements OutputStrategy {
    public function mostrar($mensaje) {
        file_put_contents("salida.txt", $mensaje . PHP_EOL, FILE_APPEND);
        echo "Mensaje guardado en salida.txt" . PHP_EOL;
    }
}

// Contexto
class Mensaje {
    private $strategy;

    public function __construct(OutputStrategy $strategy) {
        $this->strategy = $strategy;
    }

    public function setStrategy(OutputStrategy $strategy) {
        $this->strategy = $strategy;
    }

    public function mostrarMensaje($mensaje) {
        $this->strategy->mostrar($mensaje);
    }
}

// Uso
$mensaje = new Mensaje(new ConsolaOutput());
$mensaje->mostrarMensaje("Hola Mundo");

$mensaje->setStrategy(new JsonOutput());
$mensaje->mostrarMensaje("Hola Mundo");

$mensaje->setStrategy(new TxtOutput());
$mensaje->mostrarMensaje("Hola Mundo");
