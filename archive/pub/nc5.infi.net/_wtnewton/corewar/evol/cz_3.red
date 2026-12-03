;redcode-94
;assert CORESIZE == 8000
;name cz_3.red
add.ba # -4,* 11
jmz.f  # -4,> -6
nop.i  * 16,> 28
seq.ab $ -1,<  3
djn.i  # 21,<-20
dat.f  # 20,>  3
nop.x  {-12,<-20
nop.ba < 21,* 23
jmz.a  $-18,*-18
mod.a  $-15,$  6
djn.x  $ -5,#  9
sne.f  <  1,>-28
mov.x  < 23,#  4
mod.f  {  4,<-17
slt.ab @ 17,* -4
jmz.a  >-21,* 14
jmz.x  @ 28,<-22
spl.x  *-16,{  7
seq.i  { 24,*  7
djn.b  $ 15,>-20
mul.ab # 23,{-19
spl.ba >-26,<  7
jmn.i  <-28,{-29
sne.i  { 22,# 29
sub.b  * -2,@-28
djn.ab *-17,>-27
jmz.ba $ 12,<-22
mov.b  $ -4,#  9
slt.x  {-24,< 23
add.ba # 18,*-18
jmn.ab $ -9,<-17
dat.ba {-10,$ 28
sub.x  $  0,<-21
add.ba $ 27,* 21
sne.a  <-13,<-11
slt.i  @ 21,{ 23
mod.x  >-29,$ 24
end
;33
