import { Button, Stack, Typography } from '@mui/material';
import { marketplace as paths } from '@nodifi/paths/shared/marketplace.paths';
import { useNavigate } from 'react-router-dom';
import { PageContainer } from './Page/PageContainer.component';

interface NoReferralPartnersProps {
  title?: string;
  description?: string;
}

export const NoReferralPartners = ({
  title = 'No referral partners found.',
  description = 'There are no partners with an active referral agreement, please view the marketplace and create an agreement before creating a referral.',
}: NoReferralPartnersProps) => {
  const navigate = useNavigate();

  return (
    <PageContainer size={'md'}>
      <Stack width={'100%'} height={'100%'} direction={'row'} justifyContent={'center'} alignContent={'center'}>
        <Stack alignContent={'center'} justifyContent={'center'}>
          <Stack alignItems={'center'} spacing={2}>
            <Typography variant={'h2'}>{title}</Typography>
            <Typography variant={'body1'} textAlign={'center'} color={'text.secondary'} maxWidth={'568px'}>
              {description}
            </Typography>
            <Button variant={'contained'} size={'large'} onClick={() => navigate(paths.marketplace.href())}>
              Marketplace
            </Button>
          </Stack>
        </Stack>
      </Stack>
    </PageContainer>
  );
};
