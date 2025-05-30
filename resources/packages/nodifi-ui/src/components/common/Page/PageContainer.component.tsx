import { Container, ContainerProps } from '@mui/material';

export interface PageContainerProps extends Omit<ContainerProps, 'maxWidth'> {
  size?: ContainerProps['maxWidth'];
}

export const PageContainer = ({ size = 'xl', disableGutters = true, children, sx, ...rest }: PageContainerProps) => {
  return (
    <Container
      sx={{ display: 'flex', flexDirection: 'column', height: '100%', ...sx }}
      maxWidth={size}
      disableGutters={disableGutters}
      {...rest}
    >
      {children}
    </Container>
  );
};
