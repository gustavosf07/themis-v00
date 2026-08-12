#include <stdio.h>
#include <stdlib.h>

//#include <stdarg.h>
//#include <time.h>
//#include <errno.h>

#include "CMyConn.h"


CMyConn::CMyConn(void)
{
	CMyConn::init();
}//end

CMyConn::CMyConn(char *pHost)
{
	CMyConn::init();

	CMyConn::setHost(pHost);	
}//end

CMyConn::CMyConn(char *pHost, char *pUsr, char *pPwd, char *pDsn)
{
	CMyConn::init();

	CMyConn::setHost(pHost);	
	CMyConn::setUsr(pUsr);	
	CMyConn::setPwd(pPwd);	
	CMyConn::setDsn(pDsn);
	
	// Conectar a la Base de datos.
	CMyConn::connect();	
}//end

CMyConn::~CMyConn()
{
	// Desconectar la Base de datos.
	CMyConn::disconnect();
}//end
	
void
CMyConn::init(void)
{
	int i=0;

	memset(CMyConn::m_host, 0, SZ_MYHOST);
//	memset(CMyConn::m_qry, 0, SZ_MYQUERIE);
	CMyConn::setConnected(FALSE);
	m_henv=NULL;
	m_hdbc=NULL;
	m_hstmt=NULL;
/*
	for(i = 1; i <= MAX_COLUMNS; i++) {		
		memset(CMyConn::szData[i], 0, MAX_ROW_DATA_LEN);
	}
  
*/
//	memset(CMyConn::m_henv, 0, SQLHENV);
}//end


BOOL 
CMyConn::connect(void)
{

	SQLRETURN rc= 0;
	SQLHENV henv;
	SQLHDBC hdbc;
	SQLHSTMT hstmt;

	if(CMyConn::getConnected()) {
		//Ya se encuentra conectado a la BD!!!
		return TRUE;	
	}

	rc = SQLAllocHandle(SQL_HANDLE_ENV,SQL_NULL_HANDLE, &henv);	
	if ( ((rc) != SQL_SUCCESS) ) {	
		CMyConn::disconnect();
		/* Setear en las propiedades el error...ver myerror() */
		CMyConn::myerror(rc, 1, henv);
		return FALSE;
	}
	CMyConn::setHenv(henv);
	
   
	rc = SQLSetEnvAttr(CMyConn::getHenv(),SQL_ATTR_ODBC_VERSION,(SQLPOINTER)SQL_OV_ODBC3,0);
	if ( ((rc) != SQL_SUCCESS) ) {
		CMyConn::disconnect();
		/* Setear en las propiedades el error...ver myerror() */
		CMyConn::myerror(rc, 1, henv);
		return FALSE;
	}  
	

    rc = SQLAllocHandle(SQL_HANDLE_DBC, CMyConn::getHenv(), &hdbc);
	if ( ((rc) != SQL_SUCCESS) ) {
		CMyConn::disconnect();
		/* Setear en las propiedades el error...ver myerror() */
		CMyConn::myerror(rc, 1, henv);
		return FALSE;
	} 
	CMyConn::setHdbc(hdbc);

    //printf(" connecting to '%s' with user name '%s'...\n",mydsn,myuid);
    rc = SQLConnect(CMyConn::getHdbc(), CMyConn::getDsn(), SQL_NTS,  CMyConn::getUsr(), SQL_NTS, CMyConn::getPwd(), SQL_NTS);
    if ( ((rc) != SQL_SUCCESS) ) {
		CMyConn::disconnect();
		/* Setear en las propiedades el error...ver myerror() */
		CMyConn::myerror(rc, 2, hdbc);
		return FALSE;
	}

    rc = SQLSetConnectAttr(CMyConn::getHdbc(),SQL_ATTR_AUTOCOMMIT,(SQLPOINTER)SQL_AUTOCOMMIT_ON,0);
    if ( ((rc) != SQL_SUCCESS) ) {
		CMyConn::disconnect();
		/* Setear en las propiedades el error...ver myerror() */
		CMyConn::myerror(rc, 2, hdbc);
		return FALSE;
	}

    rc = SQLAllocHandle(SQL_HANDLE_STMT, hdbc, &hstmt);
    if ( ((rc) != SQL_SUCCESS) ) {
		CMyConn::disconnect();
		/* Setear en las propiedades el error...ver myerror() */
		CMyConn::myerror(rc, 2, hdbc);
		return FALSE;
	}
	CMyConn::setHstmt(hstmt);

	CMyConn::setConnected(TRUE);
	return TRUE;
}


BOOL 
CMyConn::disconnect(void)
{
  SQLRETURN rc;
  SQLHENV henv;
  SQLHDBC hdbc;
  SQLHSTMT hstmt;

	if(!CMyConn::getConnected()){
		//Ya se desconecto!!
		return TRUE;
	}
  
	hstmt= CMyConn::getHstmt();
	hdbc = CMyConn::getHdbc();
	henv = CMyConn::getHenv();

	if(hstmt != NULL) {
		rc = SQLFreeStmt(hstmt, SQL_DROP);
		if ( ((rc) != SQL_SUCCESS) ) {
			/* Setear en las propiedades el error...ver myerror() */
			CMyConn::myerror(rc, 3, hstmt);
			return FALSE;
		}
	}

	if(hdbc != NULL){
		rc = SQLDisconnect(hdbc);
		if ( ((rc) != SQL_SUCCESS) ) {
			/* Setear en las propiedades el error...ver myerror() */
			CMyConn::myerror(rc, 2, hdbc);
			return FALSE;
		}    

		rc = SQLFreeConnect(hdbc);
		if ( ((rc) != SQL_SUCCESS) ){
			/* Setear en las propiedades el error...ver myerror() */
			CMyConn::myerror(rc, 2, hdbc);
			return FALSE;
		}
	}

	if(henv != NULL) {
		rc = SQLFreeEnv(henv);
		if ( ((rc) != SQL_SUCCESS) ){
			/* Setear en las propiedades el error...ver myerror() */
			CMyConn::myerror(rc, 1, henv);
			return FALSE;
		}
	}	

	CMyConn::setConnected(FALSE);
	return TRUE;
}

void 
CMyConn::myerror(SQLRETURN rc, SQLSMALLINT htype, SQLHANDLE handle)
{
	SQLRETURN lrc;

	if( rc == SQL_ERROR || rc == SQL_SUCCESS_WITH_INFO ) 
	{
		char    szSqlState[6];
		char	szErrorMsg[SQL_MAX_MESSAGE_LENGTH];
		SQLINTEGER  pfNativeError;
		SQLSMALLINT pcbErrorMsg;
    
		lrc = SQLGetDiagRec(htype, handle,1,    
			                (SQLCHAR *)&szSqlState,
				            (SQLINTEGER *)&pfNativeError,
					        (SQLCHAR *)&szErrorMsg,
						     SQL_MAX_MESSAGE_LENGTH-1,
							(SQLSMALLINT *)&pcbErrorMsg);
    
		if(lrc == SQL_SUCCESS || lrc == SQL_SUCCESS_WITH_INFO) {
			CMyConn::setMyErr(szSqlState, szErrorMsg, pfNativeError);				
		}  
		else {
			CMyConn::setMyErr("E","Error no identificado", 9);
		}
	}
}




BOOL 
CMyConn::ejecQuerie()
{
	SQLRETURN	rc;
	SQLSMALLINT	ncol, nIndex;//, pfSqlType, pcbScale, pfNullable;;
	SQLHSTMT	hstmt;
	//SQLCHAR     szColName[MAX_NAME_LEN];
	//SQLUINTEGER pcColDef;
	SQLTCHAR	*qry;

	hstmt = CMyConn::getHstmt();
	qry = CMyConn::getQry();

	rc = SQLExecDirect(hstmt, qry,SQL_NTS);
	if ( ((rc) != SQL_SUCCESS) ) {
		CMyConn::myerror(rc, 3, hstmt);
		return FALSE;	
	}

   /* get total number of columns from the resultset */
    rc = SQLNumResultCols(hstmt,&ncol);
	if ( ((rc) != SQL_SUCCESS) ) {
		CMyConn::myerror(rc, 3, hstmt);
		return FALSE;	
	}
	CMyConn::m_cantCol = ncol;
	
    /* do the row bind */
    for(nIndex = 1; nIndex <= ncol; nIndex++)
    {
		rc = SQLBindCol(hstmt,nIndex, SQL_C_CHAR, CMyConn::m_szData[nIndex-1],
                      MAX_ROW_DATA_LEN+1,NULL);
      	if ( ((rc) != SQL_SUCCESS) ) {
			CMyConn::myerror(rc, 3, hstmt);
			return FALSE;	
		}
    }


	return TRUE;
}


BOOL 
CMyConn::getNextRow()
{
	SQLRETURN	rc;
	SQLHSTMT	hstmt;


	hstmt = CMyConn::getHstmt();	
	
	rc = SQLFetch(hstmt);
	if(rc == SQL_SUCCESS || rc == SQL_SUCCESS_WITH_INFO)
		return TRUE;
	else 		
		return FALSE;
}


BOOL
CMyConn::getCol(int ncol, char *resp)
{
	if(ncol > CMyConn::m_cantCol){
		CMyConn::setMyErr("E","El nro de Columna pedido, supera al obtenido de la query", 9);	
		return FALSE;
	}

	sprintf(resp,"%s",CMyConn::m_szData[ncol]);

	return TRUE;
}