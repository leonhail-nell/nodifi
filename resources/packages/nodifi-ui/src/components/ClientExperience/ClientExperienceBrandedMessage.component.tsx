import { Stack, Typography } from '@mui/material';
import { ReactNode } from 'react';
import { Logo } from '../common/Logo.component';

interface ClientExperienceBrandedMessageProps {
  logo?: string;
  title: string;
  children: ReactNode;
}

export const ClientExperienceBrandedMessage = ({ logo = '', title, children }: ClientExperienceBrandedMessageProps) => {
  return (
    <Stack spacing={3} margin={3}>
      {logo && <Logo src={logo} alt={'Brand logo'} maxWidth={260} pb={2} />}
      <Typography variant="h2">{title}</Typography>
      {children}
    </Stack>
  );
};
