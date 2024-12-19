import { Box, Card, CardProps, Chip, Stack, Typography, styled } from '@mui/material';

export interface ReferralPartnerCardProps {
  referralHub: App.ReferralHubs.Data.ReferralHubData;
  selected?: string;
  onSelect: (selected?: string) => void;
}

const StyledCard = styled(Card)<CardProps & { selected: boolean; disabled: boolean }>(
  ({ theme, selected, disabled }) => ({
    cursor: disabled ? 'default' : 'pointer',
    backgroundColor: selected ? theme.palette.primary.lighter : 'none',
    borderColor: selected ? theme.palette.primary.main : 'none',
    '&:hover': {
      borderColor: disabled ? 'none' : theme.palette.primary.main,
    },
    '& .MuiCardContent-root': {
      '&:last-child': {
        paddingBottom: '16px',
      },
    },
    height: '100%',
    opacity: disabled ? 0.5 : 1,
  })
);

export const ReferralPartnerCard = ({ referralHub, selected, onSelect, ...rest }: ReferralPartnerCardProps) => {
  const { id, logoPath, name, loanTypes, available } = referralHub;

  return (
    <StyledCard
      variant={'outlined'}
      onClick={() => onSelect(id)}
      selected={id === selected}
      disabled={!available}
      {...rest}
    >
      <Stack spacing={2} p={3}>
        <Stack spacing={2} alignItems={'start'}>
          {!available && (
            <Stack width={'100%'} direction={'row'} justifyContent={'space-between'}>
              {logoPath && (
                <Box
                  marginBottom={2}
                  component="img"
                  maxHeight={50}
                  src={logoPath}
                  alt={`referralHub-${name}`}
                  loading="lazy"
                />
              )}
              <Chip size={'small'} label={'Closed'} variant={'error'} />
            </Stack>
          )}
          {available && logoPath && (
            <Box
              marginBottom={2}
              component="img"
              maxHeight={50}
              src={logoPath}
              alt={`referralHub-${name}`}
              loading="lazy"
            />
          )}
          <Typography variant={'body2'}>{name}</Typography>
          <Typography variant={'small'} sx={{ color: (theme) => theme.palette.text.secondary }}>
            {loanTypes.join(', ')}
          </Typography>
        </Stack>
      </Stack>
    </StyledCard>
  );
};
