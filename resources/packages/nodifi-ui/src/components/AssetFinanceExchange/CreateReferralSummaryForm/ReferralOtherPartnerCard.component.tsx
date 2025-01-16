import OpenInNewOutlined from '@mui/icons-material/OpenInNewOutlined';
import { Box, Card, CardProps, Stack, styled } from '@mui/material';

export interface ReferralOtherPartnerCardProps {
  referralHub: App.ReferralHubs.Data.ReferralHubData;
  onClick: () => void;
}

const StyledCard = styled(Card)<CardProps>(({ theme }) => ({
  cursor: 'pointer',
  '&:hover': {
    borderColor: theme.palette.primary.main,
  },
  '& .MuiCardContent-root': {
    '&:last-child': {
      paddingBottom: '16px',
    },
  },
  height: '100%',
}));

export const ReferralOtherPartnerCard = ({ referralHub, onClick, ...rest }: ReferralOtherPartnerCardProps) => {
  const { logoPath, name } = referralHub;

  return (
    <StyledCard variant={'outlined'} {...rest} onClick={onClick}>
      <Stack spacing={2} p={3}>
        <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
          {logoPath && <Box component="img" maxHeight={50} src={logoPath} alt={`referralHub-${name}`} loading="lazy" />}
          <OpenInNewOutlined color="info" />
        </Stack>
      </Stack>
    </StyledCard>
  );
};
