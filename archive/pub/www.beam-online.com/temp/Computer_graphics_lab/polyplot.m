function polyplot(P,par);
%Plots the polynomial contained in the 2 x n array P.
%Vertices are P(1:2,1), P(1:2,2), ... , P(1:2,n), P(1:2,1)

global gra

clf;
%GRAPH PLOT AXIS
plot([0 0],[gra.ax(3) gra.ax(4)],'k',[gra.ax(1) gra.ax(2)],[0 0],'k');
axis(gra.ax);
axis('equal');
hold on
%PLOT THE POLYGON DEFINED IN P
for col=1:size(P,2)-1
  plot([P(1,col),P(1,col+1)],[P(2,col),P(2,col+1)],gra.clr);
end
pause(par.paws);
drawnow
