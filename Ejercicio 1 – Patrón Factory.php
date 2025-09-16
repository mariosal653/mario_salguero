<?php
// Interfaz Personaje
interface Personaje {
    public function atacar();
    public function velocidad();
}

// Clases concretas
class Esqueleto implements Personaje {
    public function atacar() {
        return "El Esqueleto ataca con flechas.";
    }
    public function velocidad() {
        return "Velocidad del Esqueleto: rápida.";
    }
}

class Zombi implements Personaje {
    public function atacar() {
        return "El Zombi muerde al enemigo.";
    }
    public function velocidad() {
        return "Velocidad del Zombi: lenta.";
    }
}

// Factory
class PersonajeFactory {
    public static function crearPersonaje($nivel) {
        if ($nivel === "facil") {
            return new Esqueleto();
        } elseif ($nivel === "dificil") {
            return new Zombi();
        }
        throw new Exception("Nivel no válido");
    }
}

// Uso
$nivel = "dificil";
$personaje = PersonajeFactory::crearPersonaje($nivel);
echo $personaje->atacar() . PHP_EOL;
echo $personaje->velocidad() . PHP_EOL;
