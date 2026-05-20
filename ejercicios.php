<?php

// ======================================
// PUNTO 1 - Variables y operaciones básicas
// ======================================

// 1. Sumar dos números

$numero1 = 10;
$numero2 = 5;

$suma = $numero1 + $numero2;

echo "1. La suma es: " . $suma . "<br><br>";


// 2. Restar, multiplicar y dividir

$resta = $numero1 - $numero2;
$multiplicacion = $numero1 * $numero2;
$division = $numero1 / $numero2;

echo "2. La resta es: " . $resta . "<br>";
echo "La multiplicación es: " . $multiplicacion . "<br>";
echo "La división es: " . $division . "<br><br>";


// 3. Cuadrado y cubo de un número

$numero = 3;

$cuadrado = $numero * $numero;
$cubo = $numero * $numero * $numero;

echo "3. El cuadrado es: " . $cuadrado . "<br>";
echo "El cubo es: " . $cubo . "<br><br>";


// 4. Celsius a Fahrenheit

$celsius = 30;

$fahrenheit = ($celsius * 9/5) + 32;

echo "4. Temperatura en Fahrenheit: " . $fahrenheit . "<br><br>";


// 5. Área de un triángulo

$base = 8;
$altura = 5;

$area = ($base * $altura) / 2;

echo "5. El área del triángulo es: " . $area . "<br><br>";



// ======================================
// PUNTO 2 - Condicionales
// ======================================

// 6. Número par o impar

$numero = 7;

if($numero % 2 == 0){
    echo "6. El número es par";
}else{
    echo "6. El número es impar";
}

echo "<br><br>";


// 7. Mayor de edad

$edad = 18;

if($edad >= 18){
    echo "7. Es mayor de edad";
}else{
    echo "7. Es menor de edad";
}

echo "<br><br>";


// 8. Mostrar el número mayor

$num1 = 20;
$num2 = 15;

if($num1 > $num2){
    echo "8. El número mayor es: " . $num1;
}else{
    echo "8. El número mayor es: " . $num2;
}

echo "<br><br>";


// 9. Promedio de 3 notas

$nota1 = 4.0;
$nota2 = 3.5;
$nota3 = 2.8;

$promedio = ($nota1 + $nota2 + $nota3) / 3;

echo "9. El promedio es: " . $promedio . "<br>";

if($promedio >= 3.0){
    echo "Aprueba";
}else{
    echo "No aprueba";
}

echo "<br><br>";


// 10. Validar contraseña

$contrasena = "1234";

if($contrasena == "1234"){
    echo "10. Contraseña correcta";
}else{
    echo "Contraseña incorrecta";
}

echo "<br><br>";



// ======================================
// PUNTO 4 - Bucles FOR
// ======================================

// 16. Números del 1 al 10

echo "16. Números del 1 al 10:<br>";

for($i = 1; $i <= 10; $i++){
    echo $i . "<br>";
}

echo "<br>";


// 17. Tabla de multiplicar

$numero = 5;

echo "17. Tabla del 5:<br>";

for($i = 1; $i <= 10; $i++){
    echo $numero . " x " . $i . " = " . ($numero * $i) . "<br>";
}

echo "<br>";


// 18. Suma del 1 al 100

$suma = 0;

for($i = 1; $i <= 100; $i++){
    $suma = $suma + $i;
}

echo "18. La suma del 1 al 100 es: " . $suma . "<br><br>";


// 19. Números pares del 1 al 50

echo "19. Números pares del 1 al 50:<br>";

for($i = 1; $i <= 50; $i++){
    if($i % 2 == 0){
        echo $i . "<br>";
    }
}

echo "<br>";


// 20. Contador regresivo

echo "20. Contador regresivo:<br>";

for($i = 10; $i >= 1; $i--){
    echo $i . "<br>";
}

echo "<br>";



// ======================================
// PUNTO 5 - Bucles WHILE
// ======================================

// 21. Pedir números hasta ingresar 0

$numero = 5;

while($numero != 0){
    echo "21. Número ingresado: " . $numero . "<br>";
    $numero = 0;
}

echo "<br>";


// 22. Números del 1 al 20

$i = 1;

echo "22. Números del 1 al 20:<br>";

while($i <= 20){
    echo $i . "<br>";
    $i++;
}

echo "<br>";


// 23. Sumar números hasta superar 100

$suma = 0;
$numero = 20;

while($suma <= 100){
    $suma = $suma + $numero;
}

echo "23. La suma superó 100: " . $suma . "<br><br>";


// 24. Validar contraseña

$contrasena = "admin";

while($contrasena != "1234"){
    echo "24. Contraseña incorrecta<br>";
    $contrasena = "1234";
}

echo "Contraseña correcta<br><br>";


// 25. Contar números mayores a 10

$numeros = [5, 12, 20, 8, 15];
$i = 0;
$contador = 0;

while($i < count($numeros)){

    if($numeros[$i] > 10){
        $contador++;
    }

    $i++;
}

echo "25. Cantidad de números mayores a 10: " . $contador . "<br><br>";



// ======================================
// PUNTO 6 - Arreglos
// ======================================

// 26. Arreglo de nombres

$nombres = ["Ana", "Luis", "Carlos", "María", "Sofía"];

echo "26. Nombres:<br>";

foreach($nombres as $nombre){
    echo $nombre . "<br>";
}

echo "<br>";


// 27. Recorrer arreglo con foreach

$colores = ["Rojo", "Azul", "Verde"];

echo "27. Colores:<br>";

foreach($colores as $color){
    echo $color . "<br>";
}

echo "<br>";


// 28. Buscar elemento en arreglo

$frutas = ["Manzana", "Pera", "Uva"];

if(in_array("Pera", $frutas)){
    echo "28. La fruta sí existe";
}else{
    echo "La fruta no existe";
}

echo "<br><br>";


// 29. Promedio de arreglo

$numeros = [10, 20, 30, 40, 50];

$suma = array_sum($numeros);
$promedio = $suma / count($numeros);

echo "29. El promedio es: " . $promedio . "<br><br>";


// 30. Ordenar arreglo

$numeros = [8, 3, 10, 1, 5];

sort($numeros);

echo "30. Arreglo ordenado:<br>";

foreach($numeros as $numero){
    echo $numero . "<br>";
}

?>