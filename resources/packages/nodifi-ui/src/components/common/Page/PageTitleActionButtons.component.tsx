import { Box, Button, ButtonProps, Stack, SvgIcon, Tooltip, Typography } from '@mui/material';

export interface ActionButtons extends Omit<ButtonProps, 'startIcon' | 'endIcon' | 'variant'> {
  label: string;
  tooltip?: string;
  component?: React.ElementType;
  variant?: ButtonProps['variant'];
  download?: string;
  loading?: boolean;
  startIcon?: typeof SvgIcon;
  endIcon?: typeof SvgIcon;
}

interface PageTitleActionButtonsProps {
  actions: ActionButtons[];
}

export const PageTitleActionButtons = ({ actions }: PageTitleActionButtonsProps) => {
  return (
    <Stack direction={'row'} spacing={1} sx={{ marginTop: { xs: 1, md: 0 } }}>
      {actions.map((action) => (
        <Tooltip title={action?.tooltip} key={action.label} arrow placement={'bottom'}>
          <Box>
            <Button
              component={action?.component ?? 'button'}
              href={action.href}
              disabled={action.disabled}
              variant={action.variant || 'contained'}
              color={'primary'}
              download={action?.download}
              onClick={action.onClick}
              loading={action?.loading}
              startIcon={action.startIcon && <action.startIcon fontSize={'small'} />}
              endIcon={action.endIcon && <action.endIcon fontSize={'small'} />}
            >
              <Typography variant={'button'}>{action.label}</Typography>
            </Button>
          </Box>
        </Tooltip>
      ))}
    </Stack>
  );
};
