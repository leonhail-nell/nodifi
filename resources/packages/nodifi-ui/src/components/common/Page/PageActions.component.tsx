import {
  AppBar,
  AppBarProps,
  Button,
  ButtonProps,
  Divider,
  Stack,
  SxProps,
  Theme,
  Toolbar,
  useMediaQuery,
} from '@mui/material';
import SvgIcon from '@mui/material/SvgIcon';
import { ReactNode } from 'react';
import { ModalActions } from '../../../types';

type ActionProps = {
  icon?: typeof SvgIcon;
  text: string;
  onClick: () => void;
};

interface PageActionsProps extends AppBarProps {
  children?: ReactNode;
  bottomContent?: ReactNode;
  title?: string;
  actionsSx?: SxProps<Theme>;
  actions?: ModalActions[];
  primaryAction?: ActionProps & { buttonProps?: ButtonProps };
  secondaryAction?: ActionProps & { buttonProps?: ButtonProps };
  tertiaryAction?: ActionProps & { buttonProps?: ButtonProps };
  quaternaryAction?: ActionProps & { buttonProps?: ButtonProps };
  isFullWidth?: boolean;
}

export const PageActions = ({
  primaryAction,
  secondaryAction,
  tertiaryAction,
  quaternaryAction,
  isFullWidth = false,
  bottomContent,
  ...rest
}: PageActionsProps) => {
  const isMobile = useMediaQuery((theme) => theme.breakpoints.down('sm'));

  return (
    <AppBar
      position={isMobile ? 'fixed' : 'sticky'}
      sx={(theme) => ({
        top: 'auto',
        bottom: 0,
        zIndex: 4,
        boxShadow: isMobile ? theme.shadows[4] : '0px 5px 0px 5px white',
      })}
      color={rest?.color || 'default'}
      {...rest}
    >
      <Divider sx={{ display: { xs: 'none', sm: 'block' } }} />
      <Toolbar disableGutters sx={{ paddingX: 2, paddingY: 1, gap: 1, justifyContent: 'flex-end' }}>
        {tertiaryAction && (
          <Button
            key={'stepper-tertiary-action'}
            variant={'light'}
            {...(tertiaryAction.icon && { startIcon: <tertiaryAction.icon /> })}
            onClick={tertiaryAction.onClick}
            fullWidth={isFullWidth}
            {...tertiaryAction.buttonProps}
            sx={{ marginRight: 'auto' }}
            data-testid="tertiaryAction"
          >
            {tertiaryAction?.text}
          </Button>
        )}
        {secondaryAction && (
          <Button
            key={'stepper-secondary-action'}
            variant={'light'}
            {...(secondaryAction.icon && { startIcon: <secondaryAction.icon /> })}
            onClick={secondaryAction.onClick}
            fullWidth={isFullWidth}
            {...secondaryAction.buttonProps}
            data-testid="secondaryAction"
          >
            {secondaryAction?.text}
          </Button>
        )}
        {primaryAction && (
          <Button
            key={'stepper-primary-action'}
            variant={'contained'}
            {...(primaryAction.icon && { startIcon: <primaryAction.icon /> })}
            onClick={primaryAction.onClick}
            fullWidth={isFullWidth}
            {...primaryAction.buttonProps}
            data-testid="primaryAction"
          >
            {primaryAction?.text}
          </Button>
        )}
        {quaternaryAction && (
          <>
            <Divider orientation={'vertical'} variant={'middle'} sx={{ height: 38 }} flexItem />
            <Button
              key={'stepper-quaternary-action'}
              variant={'contained'}
              {...(quaternaryAction.icon && { startIcon: <quaternaryAction.icon /> })}
              onClick={quaternaryAction.onClick}
              {...quaternaryAction.buttonProps}
              data-testid="quaternaryAction"
            >
              {quaternaryAction?.text}
            </Button>
          </>
        )}
      </Toolbar>

      {bottomContent && (
        <Stack px={{ sm: 2 }} pb={{ sm: 2 }}>
          {bottomContent}
        </Stack>
      )}
    </AppBar>
  );
};
