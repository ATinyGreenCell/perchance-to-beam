:: saves ram disk to C:\RamDisk
:: deletes previous C:\RamDisk contents
:: edit "C:\RamDisk" string to save elsewhere
@echo off
:: set ram_disk=letter of ram disk...
set ram_disk=F
echo Saving Ramdisk...
move C:\RamDisk C:\#prevrd# > nul
md C:\RamDisk
xcopy %ram_disk%:\*.* C:\RamDisk /e > nul
deltree /y C:\#prevrd# > nul
::uncomment cls to close win without a pif...
::cls
