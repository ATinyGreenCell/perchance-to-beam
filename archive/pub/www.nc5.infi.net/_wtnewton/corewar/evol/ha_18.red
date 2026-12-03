;redcode-94
;assert CORESIZE == 8000
;name ha_18.red
add.i  *  6,* 20
spl.b  # 19,* 19
mov.i  $ 11,{  9
jmp.a  $ -1,{  8
jmp.ab > -1,>-19
nop.f  @ 17,*-14
seq.a  {-20,* 21
nop.f  $ 23,*-21
spl.ba @-22,# 15
seq.f  @-18,*  6
mul.ab *-17,{  0
slt.i  {  8,#  9
jmn.ab # 17,< -6
jmp.ab @-23,* -7
jmn.b  @ 13,*  5
end
;15
