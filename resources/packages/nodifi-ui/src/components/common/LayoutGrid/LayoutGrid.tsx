import { styled } from '@mui/material';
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
  variant?: 'media' | 'container';
}

const GridWithContainer = styled(Grid, { shouldForwardProp: (prop) => prop !== 'size' })<{
  size?: {
    xs?: GridSize;
    sm?: GridSize;
    md?: GridSize;
    lg?: GridSize;
    xl?: GridSize;
  };
}>(({ theme, size }) => ({
  [theme.containerQueries.up('xs')]: {
    width: `calc(100% * ${Number(size?.xs)} / var(--Grid-parent-columns) - (var(--Grid-parent-columns) - ${Number(size?.xs)}) * (var(--Grid-parent-columnSpacing) / var(--Grid-parent-columns)))`,
  },
  [theme.containerQueries.up('sm')]: {
    width: `calc(100% * ${Number(size?.sm)} / var(--Grid-parent-columns) - (var(--Grid-parent-columns) - ${Number(size?.sm)}) * (var(--Grid-parent-columnSpacing) / var(--Grid-parent-columns)))`,
  },
  [theme.containerQueries.up('md')]: {
    width: `calc(100% * ${Number(size?.md)} / var(--Grid-parent-columns) - (var(--Grid-parent-columns) - ${Number(size?.md)}) * (var(--Grid-parent-columnSpacing) / var(--Grid-parent-columns)))`,
  },
  [theme.containerQueries.up('lg')]: {
    width: `calc(100% * ${Number(size?.lg)} / var(--Grid-parent-columns) - (var(--Grid-parent-columns) - ${Number(size?.lg)}) * (var(--Grid-parent-columnSpacing) / var(--Grid-parent-columns)))`,
  },
  [theme.containerQueries.up('xl')]: {
    width: `calc(100% * ${Number(size?.xl)} / var(--Grid-parent-columns) - (var(--Grid-parent-columns) - ${Number(size?.xl)}) * (var(--Grid-parent-columnSpacing) / var(--Grid-parent-columns)))`,
  },
}));

export const LayoutGrid = ({ children, breakPoints, variant = 'media', ...rest }: LayoutGridProps) => {
  return (
    <Grid container {...rest} {...(variant === 'container' && { sx: { containerType: 'inline-size' } })}>
      {Children.map(children, (child) => {
        if (!isValidElement(child)) return;

        if (child.type === LayoutGridItem) {
          return child;
        }

        return variant === 'container' ? (
          <GridWithContainer size={breakPoints}>{child}</GridWithContainer>
        ) : (
          <Grid size={breakPoints}>{child}</Grid>
        );
      })}
    </Grid>
  );
};
