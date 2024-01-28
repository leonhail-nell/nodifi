import { SvgIconComponent } from '@mui/icons-material';
import { Button, ButtonProps, Stack, Typography } from '@mui/material';
import { ReactElement, ReactNode } from 'react';

export interface PageTitleProps {
  title: string;
  subtitle?: string;
  actions?: {
    label: string;
    icon?: SvgIconComponent;
    variant?: ButtonProps['variant'];
    onClick?: () => void;
    component?: ButtonProps['component'];
    disabled?: ButtonProps['disabled'];
    href?: string;
  }[];
  subaction?: ReactNode;
}

export const PageTitle = ({ title, subtitle, actions, subaction }: PageTitleProps): ReactElement => {
  return (
    <Stack>
      <Stack>
        <Stack direction="row" justifyContent="space-between" alignItems="center" useFlexGap>
          <Typography variant="h2">{title}</Typography>

          {actions && (
            <Stack direction="row" spacing={1} alignItems="center" gap={1}>
              {actions.map((action) => {
                return (
                  <Button
                    key={action.label}
                    href={action?.href}
                    disabled={action.disabled}
                    data-testid={`page-${action.label.toLocaleLowerCase()}-button`}
                    component={action?.component ?? 'button'}
                    variant={action?.variant ?? 'contained'}
                    sx={{ gap: 1 }}
                    color="primary"
                    onClick={action.onClick}
                  >
                    {action.icon && <action.icon fontSize="small" />}
                    <Typography variant="button">{action.label}</Typography>
                  </Button>
                );
              })}
            </Stack>
          )}
        </Stack>
      </Stack>

      <Stack
        direction={{ xs: 'column', sm: 'row' }}
        justifyContent="space-between"
        alignItems={{ xs: 'left', sm: 'center' }}
        useFlexGap
      >
        {!!subtitle && (
          <Typography variant="h4" color={(theme) => theme.palette.text.secondary}>
            {subtitle}
          </Typography>
        )}

        {subaction && (
          <Stack direction="row" spacing={1} alignItems="center" useFlexGap>
            {subaction}
          </Stack>
        )}
      </Stack>
    </Stack>
  );
};
