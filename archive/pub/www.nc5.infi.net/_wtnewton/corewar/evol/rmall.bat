:: convert all warriors to redmaker format
:: rmconv.bat must be on path
:: 8/15/00 (b)
@echo off
if .%1==.sub goto %2
echo Converting...
set convdir=rmconv
set spec=Ac
md %convdir%
echo>%convdir%\convdocs.txt Converting to Redmaker...
for %%a in (*.red) do call %0 sub convert %%a
cls
goto end
:convert
call rmconv.bat %3 %convdir%\%spec%.red %spec%%spec%
echo>>%convdir%\convdocs.txt %spec%.red converted from %3
if %spec%==Nc echo Name limit reached
if %spec%==Mk set spec=Nc
if %spec%==Mg set spec=Mj
if %spec%==Ma set spec=Mg
if %spec%==Lh set spec=Ma
if %spec%==Le set spec=Lh
if %spec%==Kf set spec=Le
if %spec%==Kb set spec=Kf
if %spec%==Jg set spec=Kb
if %spec%==Ja set spec=Jg
if %spec%==Ij set spec=Ja
if %spec%==Ic set spec=Ij
if %spec%==Hi set spec=Ic
if %spec%==Hd set spec=Hi
if %spec%==Ge set spec=Hd
if %spec%==Gb set spec=Ge
if %spec%==Fi set spec=Gb
if %spec%==Fc set spec=Fi
if %spec%==Eh set spec=Fc
if %spec%==Ef set spec=Eh
if %spec%==Dh set spec=Ef
if %spec%==Da set spec=Dh
if %spec%==Cg set spec=Da
if %spec%==Be set spec=Cg
if %spec%==Ac set spec=Be
:end
