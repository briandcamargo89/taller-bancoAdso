<?php

// ==========================================
// USUARIOS
// ==========================================

$usuarios = [
    [
        "id" => 1,
        "nombre" => "Briand Cmargo",
        "cuenta" => "1001",
        "saldo" => 9500000,
        "password" => "1234"
    ],
    [
        "id" => 2,
        "nombre" => "Carlos Perez",
        "cuenta" => "1002",
        "saldo" => 7800000,
        "password" => "1234"
    ],
    [
        "id" => 3,
        "nombre" => "Kimberly Rincon",
        "cuenta" => "1003",
        "saldo" => 5300000,
        "password" => "1234"
    ],
    [
        "id" => 4,
        "nombre" => "Juan Sanchez",
        "cuenta" => "1004",
        "saldo" => 2600000,
        "password" => "1234"
    ],
    [
        "id" => 5,
        "nombre" => "Williton Mendoza",
        "cuenta" => "1005",
        "saldo" => 1900000,
        "password" => "1234"
    ]
];


// ==========================================
// VARIABLES
// ==========================================

$usuarioActual = null;

$retiros = [];

$transferencias = [];


// ==========================================
// INICIAR SESIÓN
// ==========================================

function iniciarSesion($usuarios)
{
    echo "\n";
    echo "====================================\n";
    echo "           BANCO ADSO\n";
    echo "====================================\n";

    $cuenta = readline("Ingrese su número de cuenta: ");

    $password = readline("Ingrese su contraseña: ");

    foreach ($usuarios as $usuario) {

        if (
            $usuario["cuenta"] == $cuenta &&
            $usuario["password"] == $password
        ) {

            echo "\n";
            echo "====================================\n";
            echo "      INICIO DE SESIÓN CORRECTO\n";
            echo "====================================\n";

            echo "Bienvenido: " . $usuario["nombre"] . "\n";
            echo "Cuenta: " . $usuario["cuenta"] . "\n";

            return $usuario;
        }
    }

    echo "\n";
    echo " Cuenta o contraseña incorrecta.\n";

    return null;
}


// ==========================================
// CONSULTAR SALDO
// ==========================================

function consultarSaldo($usuario)
{
    echo "\n";
    echo "====================================\n";
    echo "            CONSULTAR SALDO\n";
    echo "====================================\n";

    echo "Titular: " . $usuario["nombre"] . "\n";
    echo "Cuenta: " . $usuario["cuenta"] . "\n";
    echo "Saldo: $" . number_format($usuario["saldo"]) . "\n";
}


// ==========================================
// RETIRAR DINERO
// ==========================================

function retirarDinero(&$usuario, &$retiros)
{
    echo "\n";
    echo "====================================\n";
    echo "             RETIRAR DINERO\n";
    echo "====================================\n";

    $valor = readline("Ingrese el valor a retirar: ");

    $valor = (float)$valor;

    if ($valor <= 0) {

        echo "\n El valor debe ser mayor que 0.\n";

        return;
    }

    if ($valor > $usuario["saldo"]) {

        echo "\n Saldo insuficiente.\n";

        return;
    }

    $usuario["saldo"] -= $valor;

    $retiros[] = [
        "cuenta" => $usuario["cuenta"],
        "valor" => $valor,
        "fecha" => date("Y-m-d")
    ];

    echo "\n";
    echo " Retiro realizado correctamente.\n";
    echo "Valor retirado: $" . number_format($valor) . "\n";
    echo "Nuevo saldo: $" . number_format($usuario["saldo"]) . "\n";
}


// ==========================================
// CONSULTAR RETIROS
// ==========================================

function consultarRetiros($usuario, $retiros)
{
    echo "\n";
    echo "====================================\n";
    echo "             MIS RETIROS\n";
    echo "====================================\n";

    $total = 0;

    $cantidad = 0;

    foreach ($retiros as $retiro) {

        if ($retiro["cuenta"] == $usuario["cuenta"]) {

            echo "Valor: $" . number_format($retiro["valor"]);
            echo " - Fecha: " . $retiro["fecha"] . "\n";

            $total += $retiro["valor"];

            $cantidad++;
        }
    }

    echo "\n";
    echo "Cantidad de retiros: " . $cantidad . "\n";

    echo "Total retirado: $" . number_format($total) . "\n";
}


// ==========================================
// TRANSFERIR DINERO
// ==========================================

function transferirDinero(&$usuario, &$usuarios, &$transferencias)
{
    echo "\n";
    echo "====================================\n";
    echo "          TRANSFERIR DINERO\n";
    echo "====================================\n";

    $destino = readline("Ingrese la cuenta destino: ");

    $valor = readline("Ingrese el valor a transferir: ");

    $valor = (float)$valor;

    $indiceDestino = -1;

    foreach ($usuarios as $indice => $u) {

        if ($u["cuenta"] == $destino) {

            $indiceDestino = $indice;

            break;
        }
    }

    if ($indiceDestino == -1) {

        echo "\n La cuenta destino no existe.\n";

        return;
    }

    if ($destino == $usuario["cuenta"]) {

        echo "\n No puedes transferir a tu propia cuenta.\n";

        return;
    }

    if ($valor <= 0) {

        echo "\n El valor debe ser mayor que 0.\n";

        return;
    }

    if ($valor > $usuario["saldo"]) {

        echo "\n Saldo insuficiente.\n";

        return;
    }


    // Restar dinero de la cuenta actual

    $usuario["saldo"] -= $valor;


    // Sumar dinero a la cuenta destino

    $usuarios[$indiceDestino]["saldo"] += $valor;


    // Registrar transferencia

    $transferencias[] = [
        "origen" => $usuario["cuenta"],
        "destino" => $destino,
        "valor" => $valor,
        "fecha" => date("Y-m-d")
    ];


    echo "\n";
    echo " Transferencia realizada correctamente.\n";

    echo "Cuenta destino: " . $destino . "\n";

    echo "Valor transferido: $" . number_format($valor) . "\n";

    echo "Nuevo saldo: $" . number_format($usuario["saldo"]) . "\n";
}


// ==========================================
// CONSULTAR TRANSFERENCIAS
// ==========================================

function consultarTransferencias($usuario, $transferencias)
{
    echo "\n";
    echo "====================================\n";
    echo "         MIS TRANSFERENCIAS\n";
    echo "====================================\n";

    $total = 0;

    $cantidad = 0;

    foreach ($transferencias as $transferencia) {

        if ($transferencia["origen"] == $usuario["cuenta"]) {

            echo "Destino: " . $transferencia["destino"];

            echo " - Valor: $" .
                 number_format($transferencia["valor"]);

            echo " - Fecha: " .
                 $transferencia["fecha"] . "\n";

            $total += $transferencia["valor"];

            $cantidad++;
        }
    }

    echo "\n";

    echo "Cantidad de transferencias: " .
         $cantidad . "\n";

    echo "Total transferido: $" .
         number_format($total) . "\n";
}


// ==========================================
// MENÚ
// ==========================================

function menu(
    &$usuario,
    &$usuarios,
    &$retiros,
    &$transferencias
) {

    while (true) {

        echo "\n";
        echo "====================================\n";
        echo "              BANCO ADSO\n";
        echo "====================================\n";

        echo "Usuario: " . $usuario["nombre"] . "\n";

        echo "Cuenta: " . $usuario["cuenta"] . "\n";

        echo "Saldo: $" . number_format($usuario["saldo"]) . "\n";

        echo "====================================\n";

        echo "1. Consultar saldo\n";

        echo "2. Retirar dinero\n";

        echo "3. Consultar retiros\n";

        echo "4. Transferir dinero\n";

        echo "5. Consultar transferencias\n";

        echo "6. Cerrar sesión\n";

        echo "====================================\n";

        $opcion = readline("Seleccione una opción: ");


        switch ($opcion) {

            case "1":

                consultarSaldo($usuario);

                break;


            case "2":

                retirarDinero(
                    $usuario,
                    $retiros
                );

                break;


            case "3":

                consultarRetiros(
                    $usuario,
                    $retiros
                );

                break;


            case "4":

                transferirDinero(
                    $usuario,
                    $usuarios,
                    $transferencias
                );

                break;


            case "5":

                consultarTransferencias(
                    $usuario,
                    $transferencias
                );

                break;


            case "6":

                echo "\n";
                echo "Sesión cerrada.\n";

                return;


            default:

                echo "\n";
                echo " Opción no válida.\n";

                break;
        }
    }
}


// ==========================================
// PROGRAMA PRINCIPAL
// ==========================================

while (true) {

    $usuario = iniciarSesion($usuarios);

    if ($usuario != null) {

        menu(
            $usuario,
            $usuarios,
            $retiros,
            $transferencias
        );
    }

    echo "\n";

    $respuesta = readline(
        "¿Desea iniciar sesión nuevamente? (s/n): "
    );

    if (strtolower($respuesta) != "s") {

        echo "\n";
        echo "Gracias por utilizar Banco ADSO.\n";

        break;
    }
}

?>