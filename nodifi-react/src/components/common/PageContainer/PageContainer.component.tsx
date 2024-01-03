import { Container } from '@mui/material';
import { PageContainerProps } from './PageContainer.types';

export const PageContainer = ({ halfWidth = false, disableGutters = true, children, ...rest }: PageContainerProps) => {
  return (
    <Container sx={{ height: '100%' }} maxWidth={halfWidth ? 'md' : 'xl'} disableGutters={disableGutters} {...rest}>
      {children}
    </Container>
  );
};
