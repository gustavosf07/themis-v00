<?php 
/************************************************************************************************
 Pagina	      : funcionesEscritos.php
 Funcion      : Transacciones varias en archivos .PHP, relacionados con Escritos.
 Realizado por: Juan Díaz
 Proyecto	: Themis - Unlm
 Fecha 	: 19/09/2003
***********************************************************************************************/

function abrirArchivo($archivoEscrito,
                      $modo_apertura)
{
	$resultado=fopen($archivoEscrito,
					 $modo_apertura);
	return $resultado;
}

function leerArchivo($archivoEscrito,
                     $tamanio)
{
	$resultado = fgets($archivoEscrito,
            	       $tamanio);

	return $resultado;
}

function escribirArchivo($archivoEscrito,
                         $texto,
						 $tamanio)
{
	$resultado = fputs($archivoEscrito,
	                   $texto,
	                   $tamanio);

	return $resultado;
}


function cerrarArchivo($archivoEscrito)
{
	$resultado = fclose($archivoEscrito);

	return $resultado;
}

?>