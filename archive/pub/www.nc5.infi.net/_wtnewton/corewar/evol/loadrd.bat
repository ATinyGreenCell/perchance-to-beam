:: loads ram disk from C:\RamDisk
:: set ram_disk=letter of your ram disk 
:: does NOT delete, for use when RD is empty
@echo off
echo Restoring RamDisk...
set ram_disk=F
xcopy C:\RamDisk %ram_disk%:\ /e > nul
::uncomment cls to close win without a pif...
::cls
