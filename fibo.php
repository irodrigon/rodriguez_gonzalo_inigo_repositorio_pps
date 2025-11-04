<?php

//Íñigo Rodríguez Gonzalo

    function fibonacci($n){ //Se inicia la función Fibonacci.
        
        $numerosFibonacci = array(); // Se inicializa un array vacío.

        $numerosFibonacci[0] = 0; //Se deben iniciar los dos primeros valores del Array para evitar un error de índice en el bucle for.

        $numerosFibonacci[1] = 1; //El segundo valor se inicializa a 1, porque en la secuencia de Fibonacci es 1.
        
        for($i = 2; $i < $n; $i++){ // Se inicia el bucle for en 2, porque los dos primeros valores ya están inicializados.

            $numerosFibonacci[] = $numerosFibonacci[$i - 2] + $numerosFibonacci[$i - 1]; // Se llena el Array en cada iteración del bucle con la suma de los números en los dos índices anteriores.

        }
        
        
        return $numerosFibonacci; //Se devuelve un array con los números de la secuencia de Fibonacci hasta el número indicado.

    }

?>