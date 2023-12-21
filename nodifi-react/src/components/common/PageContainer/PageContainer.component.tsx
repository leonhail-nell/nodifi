import { Container, Grid } from '@mui/material';
import { PageContainerProps } from './PageContainer.types';

export const PageContainer = ({ halfWidth = false, disableGutters = true, children, ...rest }: PageContainerProps) => {
  return (
    <Container sx={{ height: '100%' }} disableGutters={disableGutters} {...rest}>
      {halfWidth && (
        <Grid sx={{ height: '100%' }} container justifyContent="center" spacing={2}>
          <Grid sx={{ height: '100%' }} item xs={12} md={6}>
            {children}
          </Grid>
        </Grid>
      )}
      {!halfWidth && children}
    </Container>
  );
};
