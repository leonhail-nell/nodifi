import { LayoutGridProps } from '@/components';
import Grid from '@mui/material/Unstable_Grid2';

export const LayoutGridItem = ({ children, breakPoints, ...rest }: LayoutGridProps) => {
  return (
    <Grid {...breakPoints} {...rest}>
      {children}
    </Grid>
  );
};
