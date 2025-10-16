<?php
//NIVEL 1: LOGICA CON FUNCIONES
 // Problema 1
function calcularDescuento( $precio,  $categoria): float {
    //aqui lo que hacemos es hacer que la categoria siempre sea minuscula independientemente
    // de como se escriba
    $categoria = strtolower($categoria);

    $descuento = 0.0;

    // Ahora hacemos un if para aplicar los diferentes descuentos
    //segun la categoria del producto.
    if ($categoria === 'electronica') {
        $descuento = 0.15; // Asi se escribe el 15%
    } elseif ($categoria === 'ropa') {
        $descuento = 0.10; // Asi se escribe el 10%
    } elseif ($categoria === 'alimentacion') {
        $descuento = 0.05; // Asi se escribe el 5% %
    } else {
        //Si ponemos una categoria que no tiene descuento
        //no aplicamo ningun descuento.
        $descuento = 0.0;
        echo "La categoria '$categoria' no tiene descuento.\n";
    }

    // Para calcular el precio que se queda, aplicamos
    //el descuento al precio original.
    $precio_final = $precio * (1 - $descuento);

    // Con el return, devolvemos el precio final con el
    //descuento ya aplicado.
    return $precio_final;
}


// Problema 2
function fizzBuzz(int $numero): string|int
{
    //Comprobamos si es divisible por 3 y 5
    if ($numero % 3 === 0 && $numero % 5 === 0) {
        return "FizzBuzz";
    }
    //Comprobamos si es divisible solo por 3
    if ($numero % 3 === 0) {
        return "Fizz";
    }
    //Comprobamos si es divisible solo por 5.
    if ($numero % 5 === 0) {
        return "Buzz";
    }
    // Devolvemos el propio numero si no se cumple lo anterior
    return $numero;
}

//Problema 3

function validarContraseña($pass)
{
    //Aqui conseguimos con strlen que cuente la longitud del valor contraseña para poder
    //clasificarla luego
    $longitud = strlen($pass);

    // Si tiene menos de 8 caracteres es debil
    if ($longitud <= 8) {
        return "La contraseña es debil";
    }
    //Aqui vemos si tiene mayuscula o no
    $tieneMayuscula = false;
    //Aqui vemos si tiene numero o no
    $tieneNumero = false;

    // Con este for lo que hacemos es comprobar los criterios
    //descritos anteriormente
    for ($i = 0; $i < $longitud; $i++) {
        $caracter = $pass[$i];
        if (ctype_upper($caracter)) {
            $tieneMayuscula = true;
        }
        // Verificamos si es un número.
        if (ctype_digit($caracter)) {
            $tieneNumero = true;
        }
        // con el break cortamos la funcion
        if ($tieneMayuscula && $tieneNumero) {
            break;
        }
    }
    //Ahora comprobamos si es fuerte
    if ($tieneMayuscula && $tieneNumero) {
        return "FUERTE";
    }
    //Si no cumple nada de lo anterior, es media
    return "MEDIA";
}

//NIVEL 2: MANIPULACION AVANZADA DE ARRAYS
//Problema 4: Encontrar el Valor Máximo
function encontrarValorMaximo($array)
{
    $maximo = $array[0];
    foreach ($array as $numero) {
        if ($numero > $maximo) {
            $maximo = $numero;
        }
    }
    return $maximo;
}

//Problema 5: Filtrar usuarios por criterios
$usuarios = [
    ['nombre' => 'Ana', 'edad' => 25, 'activo' => true],
    ['nombre' => 'Juan', 'edad' => 17, 'activo' => true],
    ['nombre' => 'Pedro', 'edad' => 35, 'activo' => false],
    ['nombre' => 'Sofía', 'edad' => 22, 'activo' => true]
];
function filtrarActivosPorEdad($usuarios, $criterio_edad) {
    $criterio_edad = strtolower($criterio_edad);
    $filtrados = array_filter($usuarios, function($usuario) use ($criterio_edad) {
        $es_activo = $usuario['activo'] === true;
        $edad = $usuario['edad'];
        $cumple_edad = false;
        // Criterio de Edad
        if ($criterio_edad === 'mayor') {
            $cumple_edad = ($edad >= 18);
        } elseif ($criterio_edad === 'menor') {
            $cumple_edad = ($edad < 18);
        }
        return $es_activo && $cumple_edad;
    });
    return array_values($filtrados);
}

?>

