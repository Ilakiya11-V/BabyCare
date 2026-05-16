Set objShell = CreateObject("Shell.Application")
objShell.ShellExecute "C:\xampp\php\php.exe", "-S localhost:3000 -t ""C:\Users\ilaki\OneDrive\Desktop\BabyCare""", "", "runas", 1
WScript.Sleep 3000
Set objIE = CreateObject("WScript.Shell")
objIE.Run "http://localhost:3000/login.php"
