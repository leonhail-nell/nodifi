import { Box, Card, CardProps, Stack, Typography, styled } from '@mui/material';

interface ReferralPartnerCardProps {
  selected?: string;
  onSelect: (selected?: string) => void;
  referralHubId: string;
  logo: string;
  name: string;
  loanTypes: string[];
}

const StyledCard = styled(Card)<CardProps & { selected: boolean }>(({ theme, selected }) => ({
  cursor: 'pointer',
  backgroundColor: selected ? theme.palette.primary.lighter : 'none',
  '&:hover': {
    borderColor: theme.palette.primary.main,
    backgroundColor: theme.palette.primary.lighter,
  },
  '& .MuiCardContent-root': {
    '&:last-child': {
      paddingBottom: '16px',
    },
  },
  height: '100%',
}));

export const ReferralPartnerCard = ({
  referralHubId,
  logo,
  name,
  loanTypes,
  selected,
  onSelect,
  ...rest
}: ReferralPartnerCardProps) => {
  return (
    <StyledCard
      variant={'outlined'}
      onClick={() => onSelect(referralHubId)}
      selected={referralHubId === selected}
      {...rest}
    >
      <Stack spacing={2} p={3}>
        <Stack spacing={2} alignItems={'start'}>
          {logo && (
            <Box
              marginBottom={2}
              component="img"
              maxHeight={50}
              src={logo}
              alt={`referralHub-${name}`}
              loading="lazy"
            />
          )}
          <Typography variant={'body2'}>{name}</Typography>
          <Typography variant={'small'} color={(theme) => theme.palette.text.secondary}>
            {loanTypes.join(', ')}
          </Typography>
        </Stack>
      </Stack>
    </StyledCard>
  );
};
