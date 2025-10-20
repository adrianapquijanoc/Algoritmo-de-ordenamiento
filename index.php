<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Algoritmos de Ordenamiento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="text-center mb-4">🧠 Algoritmos de Ordenamiento en PHP</h2>
    <form method="POST" class="card p-4 shadow">
        <div class="mb-3">
            <label for="lista" class="form-label">Ingresa una lista (separada por comas):</label>
            <input type="text" name="lista" id="lista" class="form-control" placeholder="Ej: 5, -2, 9, 1, 5, 6, 0, -3" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Selecciona el algoritmo:</label>
            <select name="algoritmo" class="form-select" required>
                <option value="bubble">Bubble Sort (Descendente)</option>
                <option value="merge">Merge Sort (Alfabético)</option>
                <option value="insertion">Insertion Sort (Alfabético)</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary w-100">Ordenar</button>
    </form>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $algoritmo = $_POST['algoritmo'];
    $lista = array_map('trim', explode(',', $_POST['lista']));
    echo "<div class='card mt-4 p-4 shadow'>";
    echo "<h5>📋 Antes de ordenar:</h5>";
    echo "<p>" . implode(', ', $lista) . "</p>";
    function bubbleSortDesc(&$array) {
        $n = count($array);
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                if ($array[$j] < $array[$j + 1]) {
                    $temp = $array[$j];
                    $array[$j] = $array[$j + 1];
                    $array[$j + 1] = $temp;
                }
            }
        }
    }
    function mergeSort($array) {
        if (count($array) <= 1) return $array;
        $medio = floor(count($array) / 2);
        $izq = mergeSort(array_slice($array, 0, $medio));
        $der = mergeSort(array_slice($array, $medio));
        return mergeArrays($izq, $der);
    }
    function mergeArrays($izq, $der) {
        $resultado = [];
        $i = $j = 0;
        while ($i < count($izq) && $j < count($der)) {
            if (strtolower($izq[$i]) < strtolower($der[$j])) {
                $resultado[] = $izq[$i++];
            } else {
                $resultado[] = $der[$j++];
            }
        }
        return array_merge($resultado, array_slice($izq, $i), array_slice($der, $j));
    }
    function insertionSort(&$array) {
        for ($i = 1; $i < count($array); $i++) {
            $clave = $array[$i];
            $j = $i - 1;
            while ($j >= 0 && strtolower($array[$j]) > strtolower($clave)) {
                $array[$j + 1] = $array[$j];
                $j--;
            }
            $array[$j + 1] = $clave;
        }
    }
    if ($algoritmo == 'bubble') {
        bubbleSortDesc($lista);
        echo "<h5>✅ Después de ordenar (Bubble Sort - Descendente):</h5>";
    } elseif ($algoritmo == 'merge') {
        $lista = mergeSort($lista);
        echo "<h5>✅ Después de ordenar (Merge Sort - Alfabético):</h5>";
    } else {
        insertionSort($lista);
        echo "<h5>✅ Después de ordenar (Insertion Sort - Alfabético):</h5>";
    }
    echo "<p>" . implode(', ', $lista) . "</p>";
    echo "</div>";
}
?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>