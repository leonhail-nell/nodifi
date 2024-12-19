import { LayoutGridProps } from '@/components';
import Grid from '@mui/material/Grid2';

export const LayoutGridItem = ({ children, breakPoints, ...rest }: LayoutGridProps) => {
  return (
    <Grid size={breakPoints} {...rest}>
      {children}
    </Grid>
  );
};
