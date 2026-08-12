#include "atlbase.h"

#define DMKEY "Software\\Themis" //where to look
#define SZ_BUFF_LOG	1024


int main(int argc, char* argv[])
{
	/*********************/
	/* Variables Locales */
	/*********************/				
	char    szBuff[SZ_BUFF_LOG]; 
	DWORD   dwSize =SZ_BUFF_LOG; 
	TCHAR	szPath[] =_T("Software\\Themis\\");
	/* Vars para Parametos de Registry */
	/* Tomo valores de Configuracion de la Registry:
		H_KEY_LOCAL_MACHINE/Software/Themis/ */
	CRegKey regKey;		
	long	err;
	char	clave[1024];
	char	valor[1024];

	/********************/
	/*      INICIO      */
	/********************/
	memset(clave, 0, 30);
	
	if(argc <2) {
		printf("error");
		return 0;
	}
	
	sprintf(clave,"%s",argv[1]);
	sprintf(valor,"%s",argv[2]);

	/* Creo Clave de Registry : Themis*/
	memset(szBuff, 0, 1024);		
	err = regKey.Create(HKEY_LOCAL_MACHINE, szPath);
	if(err) {
		//Registrar error en EventLog
		return 0;
	}

	/* Gravo Clave */	
	err= regKey.SetValue(HKEY_LOCAL_MACHINE, szPath,valor,_T(clave));
	if(err) {
		//Registrar error en EventLog
		return 0;
	}

//	printf("%s",szBuff);
	regKey.Close();

	return 0;
}
