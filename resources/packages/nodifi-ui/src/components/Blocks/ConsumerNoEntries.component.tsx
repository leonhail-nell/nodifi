import Add from '@mui/icons-material/Add';
import { Button, Stack, Typography } from '@mui/material';
import { ComponentPropsWithoutRef } from 'react';

export interface ConsumerNoEntriesProps extends ComponentPropsWithoutRef<typeof Stack> {
  title: string;
  description: string;
  buttonLabel: string;
  onClick?: () => void;
}

export const ConsumerNoEntries = ({ title, description, buttonLabel, onClick, ...rest }: ConsumerNoEntriesProps) => {
  return (
    <Stack spacing={2} paddingX={{ xs: 2, md: 0 }} {...rest}>
      <Typography variant={'h3'} color={'text.secondary'}>
        {title}
      </Typography>

      <Typography color={'text.secondary'}>{description}</Typography>

      <Button variant={'contained'} startIcon={<Add />} sx={{ alignSelf: 'start' }} onClick={onClick}>
        {buttonLabel}
      </Button>
    </Stack>
  );
};
