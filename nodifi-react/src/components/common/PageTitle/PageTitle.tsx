import { SvgIconComponent } from '@mui/icons-material';
import { Button, ButtonProps, Stack, Typography } from '@mui/material';
import { ReactElement } from 'react';

export interface PageTitleProps {
  title: string;
  subtitle?: string;
  actions?: {
    label: string;
    icon?: SvgIconComponent;
    variant?: ButtonProps['variant'];
    onClick?: () => void;
    component?: ButtonProps['component'];
    href?: string;
  }[];
}

export const PageTitle = ({ title, subtitle, actions }: PageTitleProps): ReactElement => {
  return (
    <Stack mb={4}>
      <Stack direction="row" spacing={2} justifyContent="space-between" alignItems="center">
        <Stack spacing={1}>
          <Typography variant="h2">{title}</Typography>
          {!!subtitle && (
            <Typography variant="h4" color={(theme) => theme.palette.text.disabled}>
              {subtitle}
            </Typography>
          )}
        </Stack>
        {actions && (
          <Stack direction="row" spacing={1} alignItems="center" gap={1}>
            {actions.map((action) => {
              return (
                <Button
                  key={action.label}
                  href={action?.href}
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
  );
};
