import { SvgIconComponent } from '@mui/icons-material';
import { Button, Stack, Typography } from '@mui/material';
import { ReactElement } from 'react';

export interface PageTitleProps {
  title: string;
  actions: {
    label: string;
    icon: SvgIconComponent;
    onClick: () => void;
  }[];
}

export const PageTitle = ({ title, actions }: PageTitleProps): ReactElement => {
  return (
    <Stack direction="column" mb={4}>
      <Stack direction="row" spacing={2} justifyContent="space-between" alignItems="center">
        <Typography variant="h2">{title}</Typography>

        <Stack direction="row" spacing={1} alignItems="center" gap={1}>
          {actions.map((action) => {
            return (
              <Button variant="contained" sx={{ gap: 1 }} color="primary" onClick={action.onClick}>
                <action.icon fontSize="small" />
                <Typography variant="button">{action.label}</Typography>
              </Button>
            );
          })}
        </Stack>
      </Stack>
    </Stack>
  );
};
