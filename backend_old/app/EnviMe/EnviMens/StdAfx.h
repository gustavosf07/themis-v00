// stdafx.h : include file for standard system include files,
//  or project specific include files that are used frequently, but
//      are changed infrequently
//

#if !defined(AFX_STDAFX_H__C6F12CF0_C59F_4409_A72C_F26BD3C4D4A2__INCLUDED_)
#define AFX_STDAFX_H__C6F12CF0_C59F_4409_A72C_F26BD3C4D4A2__INCLUDED_

#if _MSC_VER > 1000
#pragma once
#endif // _MSC_VER > 1000

#define WIN32_LEAN_AND_MEAN		// Exclude rarely-used stuff from Windows headers

#include <stdio.h>


// TODO: reference additional headers your program requires here
#include "atlbase.h"
#include "Clog.h"
#include "CMyConn.h"
#include <signal.h>
//#include "CSmtp.h"
#include <time.h>
#include <winsock2.h>
#include <string.h>

#define DMKEY "Software\\Themis" //where to look

//{{AFX_INSERT_LOCATION}}
// Microsoft Visual C++ will insert additional declarations immediately before the previous line.


#endif // !defined(AFX_STDAFX_H__C6F12CF0_C59F_4409_A72C_F26BD3C4D4A2__INCLUDED_)
