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

const getWidthCalc = (columns: GridSize) =>
  `calc(100% * ${Number(columns)} / var(--Grid-parent-columns) - (var(--Grid-parent-columns) - ${Number(columns)}) * (var(--Grid-parent-columnSpacing) / var(--Grid-parent-columns)))`;

const GridWithContainer = styled(Grid, { shouldForwardProp: (prop) => prop !== 'size' })<{
  size?: {
    xs?: GridSize;
    sm?: GridSize;
    md?: GridSize;
    lg?: GridSize;
    xl?: GridSize;
  };
}>(({ theme, size }) => ({
  ...(size?.xs !== undefined && {
    [theme.containerQueries.up('xs')]: {
      width: getWidthCalc(size.xs),
    },
  }),
  ...(size?.sm !== undefined && {
    [theme.containerQueries.up('sm')]: {
      width: getWidthCalc(size.sm),
    },
  }),
  ...(size?.md !== undefined && {
    [theme.containerQueries.up('md')]: {
      width: getWidthCalc(size.md),
    },
  }),
  ...(size?.lg !== undefined && {
    [theme.containerQueries.up('lg')]: {
      width: getWidthCalc(size.lg),
    },
  }),
  ...(size?.xl !== undefined && {
    [theme.containerQueries.up('xl')]: {
      width: getWidthCalc(size.xl),
    },
  }),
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
