;redcode-94
;assert CORESIZE == 8000
;name ha_36v.red
add.a  $  6,@ 19
spl.b  # 19,*  7
mov.i  $ 11,{  9
jmp.b  $ -1,{  8
jmp.ab $ -1,>-19
dat.b  # -5,{  7
nop.f  @ -4,* 14
seq.a  {-20,*-10
spl.i  @-22,# 15
seq.i  *-18,$  7
mul.b  *-17,{  0
slt.ab {  8,#  9
cmp.ab # 17,@ -6
jmp.ab @-23,* -7
jmn.f  @ 13,* -4
end
;172
