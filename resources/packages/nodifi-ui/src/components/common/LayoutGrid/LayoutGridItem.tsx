import Grid from '@mui/material/Grid2';
import { LayoutGridProps } from './LayoutGrid';

export const LayoutGridItem = ({ children, breakPoints, ...rest }: LayoutGridProps) => {
  return (
    <Grid size={breakPoints} {...rest}>
      {children}
    </Grid>
  );
};
