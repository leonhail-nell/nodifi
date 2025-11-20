import { Chip, Stack, Typography, styled } from '@mui/material';
import { formatPhoneWithPattern } from '@nodifi/utils';
import { useMemo } from 'react';

export const NewCrmHeading = () => {
  const StyledChip = styled(Chip)(() => ({
    borderRadius: 4,
  }));

  const individual = {
    name: 'Judy (Jude) Mary Thompson',
    phoneNumber: '0400 000 000',
    email: 'judy.thompson@gmail.com',
    state: 'SA',
    roles: ['Client', 'Supplier', 'Introducer'],
  };

  const individualDetails = useMemo(
    () =>
      [formatPhoneWithPattern(individual.phoneNumber), individual.email, individual.state].filter(Boolean).join(' • '),
    [individual.phoneNumber, individual.email, individual.state]
  );

  return (
    <Stack spacing={3} direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
      <Stack>
        <Typography variant="h5">{individual.name}</Typography>
        <Typography variant="h6" color="text.secondary">
          {individualDetails}
        </Typography>
      </Stack>
      <Stack direction={'row'} spacing={1}>
        {individual.roles.map((role) => (
          <StyledChip label={role} variant="info" size="small" key={role} />
        ))}
      </Stack>
    </Stack>
  );
};
