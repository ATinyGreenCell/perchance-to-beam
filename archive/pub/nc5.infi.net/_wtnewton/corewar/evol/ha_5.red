;redcode-94
;assert CORESIZE == 8000
;name ha_5.red
add.a  *  6,@ -8
spl.b  # 19,*  7
mov.i  $ 11,{  9
jmp.f  $ -1,{  8
jmp.ab > -1,>-19
dat.b  # -4,{  7
nop.ba @ -4,*-16
seq.a  {  6,*-10
spl.i  @-22,# 15
sub.i  {-18,$  7
mul.b  *-17,{  0
slt.ab {  8,#  9
cmp.ab # 17,@ -6
jmp.ab @-23,* -7
jmn.f  @ 13,* -4
end
;128
