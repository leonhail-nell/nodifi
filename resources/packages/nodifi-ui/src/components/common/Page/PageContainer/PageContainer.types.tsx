import { ContainerProps } from '@mui/material';

export interface PageContainerProps extends Omit<ContainerProps, 'maxWidth'> {
  size?: ContainerProps['maxWidth'];
}
