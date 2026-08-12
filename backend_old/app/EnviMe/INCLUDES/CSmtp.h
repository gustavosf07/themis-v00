#ifndef CSMTP_H
#define CSMTP_H

#include <stdio.h>
#include <stdlib.h>
#include <string.h>
#include <stdio.h>
#include <winsock2.h>
#include "sizes.h"

class CSmtp
{

	// Estructuras para Winsock
	struct sockaddr_in m_sAddr;
	WSADATA W; 
	SOCKET m_socket; 
	struct hostent *m_Hostent;	

	// buffer para el intercambio de datos Winsock 
	char m_dataResp[10000];
	
	int	 m_port;
	char m_host[SZ_SMTPHOST];	
	char m_destino[SZ_DIRMAIL];
	char m_origen[SZ_DIRMAIL];
	BOOL m_connected;  // indica si esta conectado al Smtp Server.	
	char m_errD[SZ_ERRBUFF]; //Descripcion del Error.

	
	void init(void);
	void setConnected(BOOL connected){m_connected = connected;}
	BOOL getConnected(){return (m_connected);}
	SOCKET getSocket(){return (m_socket);}
	void setError(char *err){sprintf(m_errD, "%s", err);}
	void getErrDesc(int lastError, char *descrip);
	struct sockaddr_in getSAddr(){return m_sAddr;}
	//char *getDataResp(){return m_dataResp;}

public:		
	CSmtp(void);
	CSmtp(char *pSmtpHost);
	CSmtp(char *pSmtpHost, int pSmtpPort);
	~CSmtp();	

	void setSmtpHost(char *pSmtpHost){sprintf(m_host,"%s",pSmtpHost);};
	void setSmtpPort(int pSmtpPort){m_port = pSmtpPort;};
	char *getError(){return m_errD;}

	void setDataSnd(char *pdataResp){sprintf(m_dataResp,"%s",pdataResp);};
	char *getDataSnd(){return m_dataResp;}

	void setDestino(char *pDestino){sprintf(m_destino,"%s",pDestino);};
	char *getDestino(){return m_destino;}

	void setOrigen(char *pOrigen){sprintf(m_origen,"%s",pOrigen);};
	char *getOrigen(){return m_origen;}
	
	BOOL connectSmtp();
	BOOL disconnectSmtp();
	
	BOOL SMTPsend ();
	BOOL SMTPrecv ();

	BOOL sendMsg(char *msg);
};

#endif//SMTP_H
