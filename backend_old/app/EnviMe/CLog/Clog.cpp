#include <stdio.h>
#include <stdlib.h>
#include <stdarg.h>
#include <time.h>
#include <errno.h>

#include "Clog.h"


CLog::CLog(void)
{
	CLog::init();
}//end

CLog::CLog(char *pName, char *pPath)
{
	CLog::init();

	CLog::setName(pName);
	CLog::setPath(pPath);
}//end

CLog::CLog(char *pName, char *pPath, Cbyte ld)
{
	CLog::init();

	CLog::setName(pName);
	CLog::setPath(pPath);
	CLog::setld(ld);
}//end

CLog::~CLog()
{
}//end
	
void
CLog::init(void)
{
	memset(CLog::m_name, 0, SZ_NAME);
	memset(CLog::m_path, 0, SZ_DIR);
	CLog::m_ld = DL_LOW;

	CLog::m_printOnScreen = FALSE;
}//end

void
CLog::setld(Cbyte ld)
{
	switch(ld){
	case DL_HIGH:
		CLog::m_ld = DL_LOW;
		break;
	case DL_MEDIUM:
		CLog::m_ld = DL_MEDIUM;
		break;
	case DL_LOW:
	default:
		CLog::m_ld = DL_HIGH;
		break;
	}//endswitch
}//end CLog::setld(Cbyte ld) 

CBOOL
CLog::logit(Cbyte ld, short ID, char *pStringFmt, ...)
{
	CBOOL rc = FALSE;
	char bufferLog[SZ_BUFF_LOG];
	char logName[256];
	char date[32];
	FILE *fpLog;

	if(strlen(m_name)){

		sprintf(bufferLog,"%s",pStringFmt);

		if(CLog::m_ld <= ld){
			time_t now = time(0);

			strftime(date, 32 , "%Y.%m.%d-%H:%M:%S", localtime(&now));

			// determinar nombre del archivo de log.       Path          FileName      Y        Y        Y        Y        M        M        D        D
			sprintf(logName, "%s/%s.%c%c%c%c%c%c%c%c.log", CLog::m_path, CLog::m_name, date[0], date[1], date[2], date[3], date[5], date[6], date[8], date[9]);
			//                      Y Y Y Y M M D D

			if(ID > 9999)
				ID = 0;

			if((fpLog = fopen(logName, "a")) != NULL){
				fprintf(fpLog, "%s[%04d]: %s\n", date, ID, bufferLog);
				rc = TRUE;
				fclose(fpLog);
			}//endif true
			else{
				if(CLog::m_printOnScreen)
					fprintf(stderr, "Error: No pude abrir el archivo de log %s (%d)\n", logName, errno);
			}//endif false

			if(CLog::m_printOnScreen){
				fprintf(stderr, "%s[%04d]: %s\n", date, ID, bufferLog);
				fflush(stderr);
			}//endif true
		}//endif true
	}//endif true

	return(rc);
}//end CLog::logit(Cbyte ld, short ID, char *pString, ...)

