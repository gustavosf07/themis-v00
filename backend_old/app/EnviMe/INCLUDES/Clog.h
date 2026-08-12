#ifndef LOG_H
#define LOG_H
#include <string.h>

#include "sizes.h"
#include "types.h"

#define DL_HIGH	3
#define DL_MEDIUM	2
#define DL_LOW		1

class CLog
{
	char m_name[SZ_NAME];
	char m_path[SZ_DIR];
	Cbyte m_ld;

	Cbyte m_printOnScreen;
public:
	CLog(void);
	CLog(char *pName, char *pPath);
	CLog(char *pName, char *pPath, Cbyte ld);
	~CLog();
	
	void init(void);

	void setName(char *pName){strncpy(m_name, pName, SZ_NAME);}
	void setPath(char *pPath){strncpy(m_path, pPath, SZ_DIR);}
	void setld(Cbyte ld);

	void printOnScreen(void){m_printOnScreen = TRUE;}
	void printOffScreen(void){m_printOnScreen = FALSE;}

	CBOOL logit(char *pString, ...);
	CBOOL logit(Cbyte ld, char *pString, ...);
	CBOOL logit(Cbyte ld, short ID, char *pString, ...);

	void flush(void);
};

#endif//LOG_H
