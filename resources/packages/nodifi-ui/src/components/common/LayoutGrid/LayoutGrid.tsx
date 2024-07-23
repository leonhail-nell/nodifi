import { LayoutGridItem } from '@/components';
import { GridProps, GridSize } from '@mui/material';
import Grid from '@mui/material/Unstable_Grid2';
import { Children, isValidElement } from 'react';

export interface LayoutGridProps extends GridProps {
  breakPoints?: {
    xs?: boolean | GridSize;
    sm?: boolean | GridSize;
    md?: boolean | GridSize;
    lg?: boolean | GridSize;
    xl?: boolean | GridSize;
  };
}

export const LayoutGrid = ({ children, breakPoints, ...rest }: LayoutGridProps) => {
  return (
    <Grid container {...rest}>
      {Children.map(children, (child) => {
        if (!isValidElement(child)) return;

        return child.type === LayoutGridItem ? child : <Grid {...breakPoints}>{child}</Grid>;
      })}
    </Grid>
  );
};
