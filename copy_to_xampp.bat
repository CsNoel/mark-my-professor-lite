@echo off

REM Set the XAMPP_PATH variable to the desired directory
set XAMPP_PATH=C:\xampp\htdocs

REM Copy the content of the current working directory to XAMPP_PATH
xcopy /s /e /y "%cd%" "%XAMPP_PATH%"

echo Copy completed successfully.
