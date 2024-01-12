import { PageContainerProps } from '@/components';
import { Container } from '@mui/material';

export const PageContainer = ({ size = 'xl', disableGutters = true, children, ...rest }: PageContainerProps) => {
  return (
    <Container
      sx={{ display: 'flex', flexDirection: 'column', height: '100%' }}
      maxWidth={size}
      disableGutters={disableGutters}
      {...rest}
    >
      {children}
    </Container>
  );
};
