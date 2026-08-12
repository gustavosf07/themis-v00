#ifndef MySql_H
#define MySql_H
#include <string.h>

#include "sizes.h"
//#include "types.h"


#ifdef HAVE_CONFIG_H
#include <myconf.h>
#endif

#ifdef WIN32
#include <windows.h>
#endif 

/* ODBC HEADERS */
#include <sql.h>
#include <sqlext.h>


class CMyConn
{
	//Para la Conexion a BD
	char m_host[SZ_MYHOST];
	SQLTCHAR *m_usr;
	SQLTCHAR *m_pwd;
	SQLTCHAR *m_mydsn;
	SQLHENV m_henv;
	SQLHDBC m_hdbc;
	SQLHSTMT m_hstmt;
	BOOL m_connected;  // indica si esta conectado a la BD	

	//Query a ejecutar.	
	SQLTCHAR *m_qry; 
	

	//Para Tratamiento del error.	
	SQLCHAR     *mErr_szSqlState;	
	SQLCHAR		*mErr_szErrorMsg;	
	SQLINTEGER  mErr_pfNativeError;

	//Resultado de Query
	SQLCHAR m_szData[MAX_COLUMNS][MAX_ROW_DATA_LEN];
	int		m_cantCol;


	void setConnected(BOOL connected){m_connected = connected;}
	BOOL getConnected(){return (m_connected);}
	void init(void);
	void myerror(SQLRETURN rc, SQLSMALLINT htype, SQLHANDLE handle);
	
	void setMyErr(char *pSqlState, char *pErrorMsg, SQLINTEGER pNError){
		
		mErr_szSqlState = (unsigned char *)pSqlState;
		mErr_szErrorMsg = (unsigned char *)pErrorMsg;		
		mErr_pfNativeError = pNError;
	}

public:	
	
	CMyConn(void);
	CMyConn(char *pHost);
	CMyConn(char *pHost, char *pUsr, char *pPwd, char *pDsn);
	~CMyConn();	

	void  setHost(char *pHost){strncpy(m_host, pHost, SZ_MYHOST);}
	char *getHost(){return (m_host);}

	void setUsr(char *pUsr){m_usr = (unsigned char *)pUsr;}
	SQLTCHAR *getUsr(){return (m_usr);}

	void setPwd(char *pPwd){m_pwd = (unsigned char *)pPwd;}
	SQLTCHAR *getPwd(){return (m_pwd);}
	
	void setDsn(char *pDsn){m_mydsn=(unsigned char *)pDsn;}		
	SQLTCHAR *getDsn(){return (m_mydsn);}

	void setHdbc(SQLHDBC  pHdbc){m_hdbc = (SQLHDBC *)pHdbc;}
	SQLHDBC getHdbc(){return(m_hdbc);}
	
	void setHenv(SQLHENV pHenv){m_henv = (SQLHENV *)pHenv;}
	SQLHENV getHenv(){return(m_henv);}

	void setHstmt(SQLHSTMT pHstmt){m_hstmt = (SQLHSTMT *)pHstmt;}
	SQLHSTMT getHstmt(){return(m_hstmt);}

	void setQry(char *pQry){m_qry=(unsigned char *)pQry;}	
	SQLTCHAR *getQry(){return (m_qry);}

	SQLCHAR	*getErrSqlState(){return(mErr_szSqlState);};
	SQLCHAR	*getErrMsg(){return(mErr_szErrorMsg);}	
	SQLINTEGER  getErrNError(){return(mErr_pfNativeError);};


	BOOL connect();
	BOOL disconnect();
	BOOL ejecQuerie();	
	BOOL getCol(int ncol, char *resp);
	BOOL getNextRow();	
};

#endif//MySql_H
