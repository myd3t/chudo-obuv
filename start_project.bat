@echo off
chcp 65001 >nul
set "PG_BIN=D:\postgres\pgsql\bin"
set "PHP=D:\php84pg\php.exe"

if not exist "%PG_BIN%\pg_ctl.exe" (
  echo PostgreSQL is not installed at D:\postgres
  pause
  exit /b 1
)

"%PG_BIN%\pg_isready.exe" -h 127.0.0.1 -p 5432 -q
if errorlevel 1 (
  echo Starting PostgreSQL...
  "%PG_BIN%\pg_ctl.exe" -D D:\pgdata -l D:\pgdata\server.log -o "-p 5432 -h 127.0.0.1" start
)

echo Starting Laravel at http://127.0.0.1:8000/catalog
start "" cmd /k ""%PHP%" "%~dp0artisan" serve --host=127.0.0.1 --port=8000"
