function [P,Tr,par] =polymovieinput2;
%Set up parameters for running polymovie.
%Define polygon vertex array, P
%Choose time, pause length between plots (speed of movie)
%Then, define sequence of transformations from the list below:
% Tr{i} = {'rotation' ,'cos(t)'};
% Tr{i} = {'translation', 'cos(t)' , 'cos(t)'};
% Tr{i} = {'x-shear','cos(t)'};
% Tr{i} = {'y-shear','cos(t)'};
% Tr{i} = {'x-stretching', 'cos(t)'};
% Tr{i} = {'y-stretching', 'cos(t)'};
% Tr{i} = {'dilation', 'cos(t)', 'cos(t)'};
% Tr{i} = {'general', 'cos(t)','cos(t)','cos(t)','cos(t)'};
%where cos(t) is replaced by any chosen function of t.

global gra

%INPUT:
%DEFINE THE ORIGINAL POLYGONAL OBJECT
P = [-2 1 1 -2; 1 1 -1 -1];
%P = [-2 1 1; 1 1 -1];
%TIME LENGTH OF MOVIE
par.T    = 4;
%TIME INCREMENTS
par.dt   = .05;
%PAUSE LENGTH BETWEEN FRAMES
par.paws = .04;
%GRAPHICS WINDOW AXIS
gra.ax   = [-3 3 -3 3];
%COLOR OF OBJECT
gra.clr  = 'r';
%DEFINE SEQUENCE OF TRANSFORMATION FUNCTIONS
i = 1;
Tr{i} = {'general', 'sin(t)','cos(t)','sin(t)','cos(t)'};
%Tr{i} = {'x-shear','cos(t)'};
%Tr{i} = {'rotation' ,'2*pi*t/3'};
%i = i + 1;
%Tr{i} = {'y-stretching', 'cos(t)'};
%Tr{i} = {'y-shear','cos(t)'};
%Tr{i} = {'translation', 't*cos(pi*t)' , 't*sin(pi*t)'};
