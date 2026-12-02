@echo off
chcp 65001 >nul
set "PG_BIN=D:\postgres\pgsql\bin"

echo Stopping Laravel server on port 8000...
for /f "tokens=5" %%p in ('netstat -ano ^| findstr ":8000" ^| findstr "LISTENING"') do taskkill /PID %%p /F >nul 2>&1

echo Stopping PostgreSQL...
"%PG_BIN%\pg_ctl.exe" -D D:\pgdata -m fast stop
pause
