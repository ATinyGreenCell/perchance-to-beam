;redcode-94
;assert CORESIZE == 8000
;name GA_24
       ORG      START
START  SEQ.X  {     4, {     4     
       SPL.BA #    -2, *    -3     
       MOV.I  {    -1, <    -4     
       DJN.I  *     1, >     3     
       JMN.F  #     0, {    -3     
       DAT.X  <     2, $     4     
       NOP.BA $     2, @     3     
       DAT.F  >    -3, <    -3     
       JMN.A  >    -2, <     0     
       JMP.X  $     4, {     2     

