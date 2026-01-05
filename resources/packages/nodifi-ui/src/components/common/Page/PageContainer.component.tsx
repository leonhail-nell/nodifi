/**
 * PageContainer - A flexible container component with customizable breakpoints
 *
 * This component wraps MUI's Container with custom breakpoint sizing and consistent styling.
 * It provides a full-height flex container that adapts to different screen sizes.
 *
 * @param size - Controls the maximum width of the container at different breakpoints
 * @param disableGutters - Removes default horizontal padding (default: true)
 * @param children - Child components to render within the container
 * @param sx - Additional styling using MUI's sx prop
 *
 * Custom Breakpoints (Steve's Configuration):
 *   - xs: 0px    (extra-small)
 *   - sm: 552px  (small)
 *   - md: 760px  (medium)
 *   - lg: 1152px (large)
 *   - xl: 1488px (extra-large)
 *
 * @example
 * <PageContainer size="lg">
 *   <Children />
 * </PageContainer>
 */
import { Container, ContainerProps } from '@mui/material';

interface PageContainerProps extends Omit<ContainerProps, 'maxWidth'> {
  size?: ContainerProps['maxWidth'];
}

export const PageContainer = ({ size = 'xl', disableGutters = true, children, sx, ...rest }: PageContainerProps) => {
  return (
    <Container
      sx={{
        display: 'flex',
        flexDirection: 'column',
        height: '100%',
        marginY: 0,
        paddingX: !disableGutters ? '16px !important' : '0',
        ...sx,
      }}
      maxWidth={size}
      disableGutters={disableGutters}
      {...rest}
    >
      {children}
    </Container>
  );
};
