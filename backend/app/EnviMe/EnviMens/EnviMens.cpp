// EnviMens.cpp : Defines the entry point for the console application.
//

#include "stdafx.h"

// Campos a utilizar en el mensaje a enviar
char idAlarma[12], fecha[10], hora[10], destino[60], descrip[256];	

//Variables para el Log
CLog logit;	
char errMsg[512];

//Variables necesarias para WinSock
struct  sockaddr_in A; WSADATA W; SOCKET S; struct hostent *H;	
char    msgBuff [10000];	//buffer para intercambio de informacion

//Para la lectura de claves de Registry
char    szBuff[SZ_BUFF_LOG]; 
DWORD   dwSize =SZ_BUFF_LOG; 
TCHAR	szPath[] =_T("Software\\Themis\\");

CMyConn myConn, myConnUpd;	


void
shutDown(int signo)
{
	int rc;
	CRegKey regKey;
	LONG	err;
	char logD[SZ_BUFF_LOG];	

	logit.logit(3, 9090, "El sistema esta bajando...");
	
	memset(szBuff, 0, SZ_BUFF_LOG);		
	err = regKey.Create(HKEY_LOCAL_MACHINE, szPath);
	if(err) {
		//Registrar error en EventLog
		logit.logit(3,9020,"Error al acceder clave en Registry");
		
	}
	else{
		regKey.SetValue(HKEY_LOCAL_MACHINE, szPath,"OFF","EnviMe");
		regKey.Close();
	}

	rc = myConnUpd.disconnect();
	rc = myConn.disconnect();
	if(rc==TRUE) {
		logit.logit(3,1030,"DESCONEXION A MYSQL OK!!!");
	}
	else {
		sprintf(logD,"DESCONEXION[%s][%d:%s]",myConn.getErrSqlState(), myConn.getErrNError(), myConn.getErrMsg());
		logit.logit(3,1032,logD);		
	}


	//	signal(SIGTERM, shutDown);
}//end shutDown(int signo)



void
getErrDesc(int lastError, char *descrip)
{
	switch(lastError) {
	case WSANOTINITIALISED:
		sprintf(descrip, "WSANOTINITIALISED");
		break;
	case WSAENETDOWN:
		sprintf(descrip, "WSAENETDOWN");
		break;
	case WSAEFAULT:
		sprintf(descrip, "WSAEFAULT");
		break;
	case WSAENOTCONN:
		sprintf(descrip, "WSAENOTCONN");
		break;
	case WSAEINTR:
		sprintf(descrip, "WSAEINTR");
		break;
	case WSAEINPROGRESS:
		sprintf(descrip, "WSAEINPROGRESS");
		break;
	case WSAENETRESET:
		sprintf(descrip, "WSAENETRESET");
		break;
	case WSAENOTSOCK:
		sprintf(descrip, "WSAENOTSOCK");
		break;
	case WSAEOPNOTSUPP:
		sprintf(descrip, "WSAEOPNOTSUPP");
		break;
	case WSAESHUTDOWN:
		sprintf(descrip, "WSAESHUTDOWN");
		break;
	case WSAEWOULDBLOCK:
		sprintf(descrip, "WSAEWOULDBLOCK");
		break;
	case WSAEMSGSIZE:
		sprintf(descrip, "WSAEMSGSIZE");
		break;
	case WSAEINVAL:
		sprintf(descrip, "WSAEINVAL");
		break;
	case WSAECONNABORTED:
		sprintf(descrip, "WSAECONNABORTED");
		break;
	case WSAETIMEDOUT:
		sprintf(descrip, "WSAETIMEDOUT");
		break;
	case WSAECONNRESET:
		sprintf(descrip, "WSAECONNRESET");
		break;
	default:
		sprintf(descrip, "Error no Clasificado");		
	}		
}


// SMTPsend agrega un \n al final del string y envia el mensaje
int SMTPsend (char *msg)
{
	int rc;

	sprintf (msgBuff, "%s\r\n", msg);

  	rc = send (S, msgBuff, strlen (msgBuff), 0);
	if (rc != SOCKET_ERROR) {
		// Envio Ok
		return 1;
	} else {
		logit.logit(3,2010,"Send ERROR %i\n", WSAGetLastError ());
		return 0;
	}
}


// SMTPrecv recibe string del SMTP server
int SMTPrecv ()
{
	int rc;

 	rc = recv (S, msgBuff, 10000, 0);
	if (rc != SOCKET_ERROR) {
		msgBuff [rc] = 0;
		//Recibir Msg Ok.
		return 1;
	} else {
		logit.logit(3,2110,"Recv ERROR %i\n", WSAGetLastError ());
		return 0;
	}
}




BOOL 
enviarAlarma()
{
	char	smtpOrigen[SZ_DIRMAIL], smtpHost[SZ_SMTPHOST], smtpPort[SZ_SMTPPORT];
	CRegKey regKey;
	LONG	err;
	char	parMsg[20], smtpDErr[50];
	int		rc, iSmtpPort;


	/* Leo Clave de Registry : Themis*/
	memset(szBuff, 0, SZ_BUFF_LOG);		
	err = regKey.Create(HKEY_LOCAL_MACHINE, szPath);
	if(err) {
		//Registrar error en EventLog
		logit.logit(3,2210,"Error al leer clave en Registry");
		return FALSE;
	}


	/***************************/
	/* Leo Valores de Registry */
	/***************************/


	/* PORT */
	memset(smtpPort, 0, SZ_SMTPPORT);
	dwSize =SZ_SMTPPORT;
	err= regKey.QueryValue(smtpPort,_T("SmtpPort"),&dwSize);
	if(err) {
		logit.logit(3,2112,"Read SmtpPort Error");
		return FALSE;
	}	
	iSmtpPort = atoi(smtpPort);

	/* HOST */
	memset(smtpHost, 0, SZ_SMTPHOST);
	dwSize =SZ_SMTPHOST;
	err= regKey.QueryValue(smtpHost,_T("SmtpHost"),&dwSize);
	if(err) {
		logit.logit(3,2114,"Read SmtpHost Error");
		return FALSE;
	}		

	/* ORIGEN para envio de mails (from) */
	memset(smtpOrigen, 0, SZ_DIRMAIL);
	dwSize =SZ_DIRMAIL;
	err= regKey.QueryValue(smtpOrigen,_T("SmtpOrigen"),&dwSize);
	if(err) {
		logit.logit(3,2116,"Read SmtpOrigen Error");
		return FALSE;
	}		

	regKey.Close();

	/* Conexion al SmtpServer */

	rc = WSAStartup (0x101, &W);
  	if (rc != 0) {
		logit.logit(3, 2120,"WSAStartup ERROR %i\n", WSAGetLastError ());
	}

  	S = socket (AF_INET, SOCK_STREAM, 0);
  	if (S == INVALID_SOCKET) {
		
		rc = WSAGetLastError ();
		getErrDesc(rc, smtpDErr);
		sprintf (errMsg,"socket ERROR [%d]: %s\n", rc, smtpDErr);
		logit.logit(3,2122, errMsg);
		rc = WSACleanup ();
		return FALSE;
	}

  	A.sin_family = AF_INET;
  	A.sin_port = htons (iSmtpPort);	// Puerto Smtp
  	H = gethostbyname (smtpHost); 	// Host Smtp
  	if (!H) {

		rc = WSAGetLastError ();
		getErrDesc(rc, smtpDErr);
		sprintf (errMsg,"gethostbyname ERROR [%d]: %s\n", rc, smtpDErr);
		logit.logit(3,2124, errMsg);
		rc = WSACleanup ();
		return FALSE;
	}

  	A.sin_addr.s_addr=*((unsigned long *) H->h_addr);
  	rc = connect (S, (struct sockaddr *) &A, sizeof (A));
	if (rc == SOCKET_ERROR) {

		rc = WSAGetLastError ();
		getErrDesc(rc, smtpDErr);
		sprintf (errMsg,"connect  ERROR [%d]: %s\n", rc, smtpDErr);
		logit.logit(3,2126, errMsg);
		rc = WSACleanup ();
		return FALSE;		
	}

	if (SMTPrecv () == 0) {		
		return FALSE;
	}


	/* Comienzo Envio del mensaje */
	if (SMTPsend ("HELO Themis") == 0) {		
		return FALSE;
	} 

	if (SMTPrecv () == 0) {		
		return FALSE;
	}

	
	sprintf(parMsg,"MAIL FROM: %s", smtpOrigen);
	if (SMTPsend (parMsg) == 0) {		
		return FALSE;
	}

	if (SMTPrecv () == 0) {		
		return FALSE;
	}

	sprintf(parMsg,"RCPT TO: %s",destino);	
	if (SMTPsend (parMsg) == 0) {		
		return FALSE;
	}

	if (SMTPrecv () == 0) {		
		return FALSE;
	}
    
	if (SMTPsend ("DATA") == 0) {		
		return FALSE;
	}

	if (SMTPrecv () == 0) {		
		return FALSE;
	}
	
	if (SMTPsend ("Subject: Alarma desde Themis") == 0) {		
		return FALSE;
	}

    if (SMTPsend (descrip) == 0) {		
		return FALSE;
	}


	if (SMTPsend (".") == 0) {		
		return FALSE;
	}

	if (SMTPrecv () == 0) {		
		return FALSE;
	}

	//Finalizo la comunicacion.	
	if (SMTPsend ("QUIT") == 0) {		
		return FALSE;
	}

	if (SMTPrecv () == 0) {		
		return FALSE;
	}


	/* Finalizo Conexion */
  	rc = WSACleanup ();
	if (rc != 0) {
		
		rc = WSAGetLastError ();
		getErrDesc(rc, smtpDErr);
		sprintf (errMsg,"WSACleanup ERROR [%d]: %s\n", rc, smtpDErr);
		logit.logit(3,2128, errMsg);		
		return FALSE;
	}


return TRUE;
}



int main(int argc, char* argv[])
{
	/*********************/
	/* Variables Locales */
	/*********************/		

	CBOOL rc, connBD;
	
	/* Vars para Qry */
	char errSS[7], logD[SZ_BUFF_LOG];	
	char fechaAct[10], horaAct[10], qry[SZ_BUFF_LOG];

	/* Vars para Parametos de Registry */
	/* Tomo valores de Configuracion de la Registry:
		H_KEY_LOCAL_MACHINE/Software/Themis/ */
	CRegKey regKey;
	char	szLogSc[3];
	char	myDsn[SZ_MYDSN];
	char	myHost[SZ_MYHOST], myUsr[SZ_MYUSR], myPwd[SZ_MYPWD];
	char	monitorear[3],dormir[3];

	char	estado[3], descripA[40];
	LONG	err;
	
	
	/********************/
	/*      INICIO      */
	/********************/
	//	Catch signal ...
	signal(SIGTERM, shutDown);
	signal(SIGABRT, shutDown);
	signal(SIGFPE, shutDown);
	signal(SIGILL, shutDown);
	signal(SIGSEGV, shutDown);


	memset(estado, 0, 3);		
	
	/* Creo Clave de Registry : Themis*/
	memset(szBuff, 0, SZ_BUFF_LOG);		
	err = regKey.Create(HKEY_LOCAL_MACHINE, szPath);
	if(err) {
		//Registrar error en EventLog
		return 0;
	}

	regKey.SetValue(HKEY_LOCAL_MACHINE, szPath,"ON","EnviMe");

	/* Obtengo Clave LogDir */
	err= regKey.QueryValue(szBuff,_T("LogDir"),&dwSize);
	if(err) {
		//Registrar error en EventLog
		return 0;
	}

	/* Obtengo Clave LogPrintOnScreen */
	dwSize =sizeof(szLogSc);
	err= regKey.QueryValue(szLogSc,_T("LogPrintOnScreen"), &dwSize);
	if(err) {
		//Registrar error en EventLog
		return 0;
	}

	logit.setld(3);
	logit.setName("EnviMens");
	logit.setPath(szBuff);
	
	if(!strncmp(szLogSc,"SI",2))
		logit.printOnScreen(); 
	else
		logit.printOffScreen();

	logit.logit(3,1000,"Inicio EnviMens...");

	
	/********************/
	/* Conexion a MySql */
	/********************/
	
	/* Lectura de Parametros de BD  */	

	/* HOST */
	memset(myHost, 0, SZ_MYHOST);
	dwSize =SZ_BUFF_LOG;
	err= regKey.QueryValue(myHost,_T("myHost"),&dwSize);
	if(err) {
		logit.logit(3,1010,"Read myHost Error");
		return 0;
	}
		
	myConn.setHost(myHost);
	myConnUpd.setHost(myHost);
	
	/* USER */
	memset(myUsr, 0, SZ_MYUSR);
	dwSize =SZ_BUFF_LOG;
	err= regKey.QueryValue(myUsr,_T("myUsr"),&dwSize);
	if(err) {
		logit.logit(3,1012,"Read myPort Error");
		return 0;
	}
	
	myConn.setUsr(myUsr);
	myConnUpd.setUsr(myUsr);

	/* PWD: Agregar Encriptacion con md5 */
	memset(myPwd, 0, SZ_MYUSR);
	dwSize =SZ_BUFF_LOG;
	err= regKey.QueryValue(myPwd,_T("myPwd"),&dwSize);
	if(err) {
		logit.logit(3,1014,"Read myPwd Error");
		return 0;
	}

	myConn.setPwd(myPwd);
	myConnUpd.setPwd(myPwd);

	/* DSN */
	memset(myDsn, 0, SZ_MYUSR);
	dwSize =SZ_BUFF_LOG;
	err= regKey.QueryValue(myDsn,_T("myDsn"),&dwSize);
	if(err) {
		logit.logit(3,1016,"Read myDsn Error");
		return 0;
	}	

	myConn.setDsn(myDsn);
	myConnUpd.setDsn(myDsn);

	/* CONEXION A BD MYSQL */
	rc = myConnUpd.connect();
	rc = myConn.connect();
	if(rc==TRUE) {
		logit.logit(3,1018,"CONEXION A MYSQL OK!!!");
		connBD = TRUE;
	}
	else {
		sprintf(errSS,"%s",myConn.getErrSqlState());
		sprintf(logD,"CONEXION[%s][%d:%s]",errSS, myConn.getErrNError(), myConn.getErrMsg());		
		logit.logit(3,2000,logD);
		connBD = FALSE;
		// Monitoreo, esperando conexion a BD...
	}

	
	
	/* CONTROL para seguir monitoreando */
	memset(monitorear, 0, 2);
	dwSize =sizeof(dwSize);
	err= regKey.QueryValue(monitorear,_T("Monitorear"),&dwSize);
	if(err) {
		logit.logit(3,1020,"Read Monitorear Error");
		return 0;
	}		
	
	
	while(!strncmp(monitorear, "SI", 2)){

		if(!strncmp(dormir, "SI", 2)) {
		
			// Leer Configuracion para dejar de monitorear
			dwSize =sizeof(dwSize);
			err= regKey.QueryValue(monitorear,_T("Monitorear"),&dwSize);
			if(err) {
				logit.logit(3,1102,"Read Monitorear Error");
				strncpy(monitorear, "NO", 2);
			}		

			// Leer Configuracion para dormir
			dwSize =sizeof(dwSize);
			err= regKey.QueryValue(dormir,_T("dormir"),&dwSize);
			if(err) {
				logit.logit(3,1102,"Read Dormir Error");
				strncpy(dormir, "NO", 2);
			}	
		

			continue;
		}

		/**************************/
		/* Verifico Conexion a BD */
		/**************************/
		if ( connBD == FALSE) {
			// Intento conexion...
			rc = myConnUpd.connect();
			rc = myConn.connect();
			if(rc==TRUE) {
			//	logit.logit(3,1018,"CONEXION A MYSQL OK!!!");
				connBD = TRUE;
			}
			else {
				sprintf(errSS,"%s",myConn.getErrSqlState());
				sprintf(logD,"CONEXION[%s][%d:%s]",errSS, myConn.getErrNError(), myConn.getErrMsg());		
				logit.logit(3,2000,logD);
				connBD = FALSE;
				// Monitoreo, esperando conexion a BD...
			}
		}

		else {
			
			/********************/
			/*      QUERY       */
			/********************/
			
			/* Obtengo Fecha y Hora Actual */
			time_t now = time(0);
			strftime(fechaAct, 19 , "\"%Y-%m-%d\"", localtime(&now));
			strftime(horaAct, 19 , "\"%H:%M:00\"", localtime(&now));
	
			sprintf(qry,"SELECT a.idAlarma, a.Hora, a.Fecha, a.Estado, t.destino, e.descripcion\
						 FROM EVE_Alarmas a, EVE_DestinatAlarmas d, EVE_TipoDestino t, EVE_Eventos e \
						 WHERE a.idAlarma = d.idAlarma and d.idDestinatario = t.idDestinatario and e.idAlarma=a.idAlarma \
						  AND a.Fecha = %s and a.Hora = %s \
						  AND a.Estado = 'AC' \
						 ORDER BY a.Fecha, a.Hora desc", fechaAct, horaAct);

			myConn.setQry(qry);
			rc = myConn.ejecQuerie();
			if (rc == FALSE) {
//				sprintf(logD,"WHILE DESCONEXION[%s][%d:%s]",myConn.getErrSqlState(), myConn.getErrNError(), myConn.getErrMsg());
				myConn.disconnect();
				myConnUpd.disconnect();
				connBD = FALSE;
			}

			rc = myConn.getNextRow();
	//		if(rc == FALSE)
	//			logit.logit(3,1001,"No hay mensajes para enviar");

			while(rc == TRUE) {
				rc = myConn.getCol(0, idAlarma);
				rc = myConn.getCol(1, hora);
				rc = myConn.getCol(2, fecha);
				rc = myConn.getCol(4, destino);
				rc = myConn.getCol(5, descrip);
		
				sprintf(logD,"FECHA:%s HORA:%s DESTINO:%s DESCRIP:%s",hora,fecha,destino,descrip);
				logit.logit(3,1100,logD);
		
				/* Envio Mensaje */		
				rc = enviarAlarma();
				if ( rc == TRUE) {
					sprintf(estado, "OK");
					sprintf(descripA, " ");
				}
				else {
					sprintf(estado, "ER");
					sprintf(descripA,"No se envio la alarma");
				}
			
				/* Actualizo Estado de la Alarma */
				memset (qry, 0, SZ_BUFF_LOG);

				sprintf(qry,"UPDATE EVE_Alarmas SET  EVE_Alarmas.estado='%s', EVE_Alarmas.descrip='%s' \
							 WHERE idAlarma =%s and Fecha ='%s' and Hora ='%s'",
							 estado, descripA, idAlarma, fecha, hora);

				logit.logit(3,2020,qry);
				myConnUpd.setQry(qry);
				myConnUpd.ejecQuerie();

				rc = myConn.getNextRow();
			}

		}
	
		// Leer Configuracion para dejar de monitorear
		dwSize =sizeof(dwSize);
		err= regKey.QueryValue(monitorear,_T("Monitorear"),&dwSize);
		if(err) {
			logit.logit(3,1102,"Read Monitorear Error");
			strncpy(monitorear, "NO", 2);
		}		

		// Leer Configuracion para dormir
		dwSize =sizeof(dwSize);
		err= regKey.QueryValue(dormir,_T("dormir"),&dwSize);
		if(err) {
			logit.logit(3,1102,"Read Dormir Error");
			strncpy(dormir, "NO", 2);
		}	
	}


	
	/***********************/
	/*        FIN          */
	/***********************/
	rc = myConnUpd.disconnect();
	rc = myConn.disconnect();
	if(rc==TRUE) {
		logit.logit(3,1030,"DESCONEXION A MYSQL OK!!!");
	}
	else {
		sprintf(logD,"DESCONEXION[%s][%d:%s]",myConn.getErrSqlState(), myConn.getErrNError(), myConn.getErrMsg());
		logit.logit(3,1032,logD);		
	}

	regKey.SetValue(HKEY_LOCAL_MACHINE, szPath,"OFF","EnviMe");
	regKey.Close();


	return 0;
}




