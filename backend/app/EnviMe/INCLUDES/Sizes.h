/******************************************************************************/
/*** Nombre: sizes.h                                                        ***/
/*** Descripcion: Contiene todas las definiciones de tama#os del programa.  ***/
/*** Fecha: Agosto 2003.                                                    ***/
/*** Autor: Veronica Galati.                                                ***/
/******************************************************************************/
#ifndef SIZES_H
#define SIZES_H

// General Sizes.
#define SZ_NAME		20                // Tama#o del nombre de un archivo.
#define SZ_DIR		256               // Tama#o del nombre de un directorio.
#define SZ_ABS_NAME	SZ_DIR + SZ_NAME  // Tama#o del nombre absoluto de un arch.
#define SZ_MSG		257               // Tama#o del mensaje a enviar.
#define SZ_BUFF_LOG	1024              // Largo del buffer para log.
#define SZ_DATE_LOG	64                // Largo del buffer de la fecha.

// MYSQL Connection
#define SZ_MYHOST		20                // Largo de un host name MySql.
#define SZ_MYUSR		20                // Largo de un usr name MySql.
#define SZ_MYPWD		20                // Largo de un pwd name MySql.
#define SZ_MYQUERIE	1024				// Largo del buffer para queries.
#define SZ_MYDSN	30					//Largo del nombre del DSN
#define MAX_NAME_LEN 95
#define MAX_COLUMNS 255
#define MAX_ROW_DATA_LEN 255

#define SZ_DATA		256               // Largo del buffer de datos.

//SMTP Connection
#define SZ_SMTPHOST		100
#define SZ_SMTPPORT		6
#define SZ_ERRBUFF		512
#define SZ_DIRMAIL		100

// Special Sizes.


#endif //SIZES_H
