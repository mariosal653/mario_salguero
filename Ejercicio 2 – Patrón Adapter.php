<?php
// Sistema antiguo (Windows 7)
class ArchivoWin7 {
    public function abrirArchivo7($nombre) {
        return "Archivo $nombre abierto en Windows 7.";
    }
}

// Interfaz que Windows 10 espera
interface IArchivo {
    public function abrir($nombre);
}

// Windows 10 abre directamente
class ArchivoWin10 implements IArchivo {
    public function abrir($nombre) {
        return "Archivo $nombre abierto en Windows 10.";
    }
}

// Adapter para compatibilidad con Win7
class AdaptadorWin7 implements IArchivo {
    private $archivoWin7;

    public function __construct(ArchivoWin7 $archivoWin7) {
        $this->archivoWin7 = $archivoWin7;
    }

    public function abrir($nombre) {
        return $this->archivoWin7->abrirArchivo7($nombre);
    }
}

// Uso
$archivoWin7 = new ArchivoWin7();
$adaptador = new AdaptadorWin7($archivoWin7);

$archivos = [
    new ArchivoWin10(),
    $adaptador
];

foreach ($archivos as $sistema) {
    echo $sistema->abrir("documento.docx") . PHP_EOL;
}
