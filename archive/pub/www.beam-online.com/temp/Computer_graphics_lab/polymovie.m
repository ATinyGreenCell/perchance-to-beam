%Sample script file to make a movie of a polygonal shape under a 
%time varying sequence of linear transformations.

clear global gra
global gra

clear Mfun P Tr par

%INPUT MOVIE INFORMATION FILE NAME
inpN = input('polymovieinput number:');
polinp = str2func(['polymovieinput',num2str(inpN)]);

%RETRIEVE MOVIE INFORMATION
[P,Tr,par] = feval(polinp);

%CREATE TRANSFORMATION FUNCTIONS FROM INPUT
%TRANSPOSE POLYGON MATRIX (columns define 2D points)
P = [P P(:,1)];
P(3,:) = 1;
for i=1:length(Tr)
  switch Tr{i}{1}
    case 'translation'
      Mfun{i} = ['[1 0 ',Tr{i}{2},';0 1 ',Tr{i}{3},';0 0 1]'];
    case 'rotation'
      Mfun{i} = ['[cos(',Tr{i}{2},') -sin(',Tr{i}{2},') 0; ',...
          'sin(',Tr{i}{2},') cos(',Tr{i}{2},') 0; 0 0 1]'];
    case 'x-stretching'
      Mfun{i} = ['[1 ',Tr{i}{2},' 0; 0 1 0; 0 0 1]'];
    case 'y-stretching'
      Mfun{i} = ['[1  0 0; ',Tr{i}{2},' 1 0; 0 0 1]'];
    case 'dilation'
      Mfun{i} = ['[',Tr{i}{2},' 0 0; 0 ',Tr{i}{3},' 0; 0 0 1]'];
    case 'x-shear'
      Mfun{i} = ['[1, ',Tr{i}{2},' 0; 0 1 0; 0 0 1]'];
    case 'y-shear'
      Mfun{i} = ['[1  0 0; ',Tr{i}{2},' 1 0; 0 0 1]'];
    case 'general'
      Mfun{i} = ['[',Tr{i}{2},',',Tr{i}{3},' 0; ',...
          Tr{i}{4},',',Tr{i}{5},' 0; 0 0 1]'];
    otherwise
      error('Something''s wrong with input file!!');
  end
end

%OPEN PLOT WINDOW AND CLEAR IF NECESARY
figure(1);

%PLOT ORIGINAL POSitON OF POLYGON
polyplot(P,par);

%PLOT SEQUENCE OF TRANSFORMED OBJECTS
for t=0:par.dt:par.T
  Pt = P;
  %APPLY TRANSFORMATIONS IN varargin TO A
  for k=1:length(Mfun)
    Pt = eval(Mfun{k})*Pt;
  end
  polyplot(Pt,par);
end
