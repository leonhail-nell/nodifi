import Grid, { GridProps, GridSize } from '@mui/material/Grid';
import { Children, isValidElement } from 'react';
import { LayoutGridItem } from './LayoutGridItem';

export interface LayoutGridProps extends GridProps {
  breakPoints?: {
    xs?: GridSize;
    sm?: GridSize;
    md?: GridSize;
    lg?: GridSize;
    xl?: GridSize;
  };
}

export const LayoutGrid = ({ children, breakPoints, ...rest }: LayoutGridProps) => {
  return (
    <Grid container {...rest}>
      {Children.map(children, (child) => {
        if (!isValidElement(child)) return;

        return child.type === LayoutGridItem ? child : <Grid size={breakPoints}>{child}</Grid>;
      })}
    </Grid>
  );
};
