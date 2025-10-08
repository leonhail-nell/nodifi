import MailOutline from '@mui/icons-material/MailOutline';
import Phone from '@mui/icons-material/Phone';
import { Stack, Typography } from '@mui/material';
import { formatPhoneWithPattern } from '@nodifi/utils';
import { MarketplaceEditProfileSchemaType } from '../../schemas';
import { StyledCard } from '../Cards/StyledCard.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { Logo } from '../common/Logo.component';

export const MarketplaceProfileCard = ({
  data,
  profile,
}: {
  data?: App.ReferralHubs.Data.ReferralHubData;
  profile: MarketplaceEditProfileSchemaType;
}) => {
  return (
    <StyledCard>
      <Stack spacing={1}>
        <Logo
          src={data?.logoPath ?? ''}
          alt={'Asset Finance Exchange Logo'}
          display={'flex'}
          maxWidth={200}
          marginTop={4}
          marginBottom={2}
        />

        <Typography variant={'body2'}>{data?.name}</Typography>

        <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} rowSpacing={1}>
          {data?.fees &&
            data.fees.map((fee, index) => (
              <Stack key={index}>
                <Typography variant={'small'}>{fee.loanType}</Typography>
                <Typography variant={'small'} color={'text.primary'}>
                  {fee.description}
                </Typography>
              </Stack>
            ))}
        </LayoutGrid>
      </Stack>

      <Stack spacing={1} marginTop={1}>
        {profile.contactPhone && (
          <Stack direction={'row'} spacing={2} alignItems={'center'}>
            <Phone fontSize={'small'} />
            <Typography variant={'small'} color={'text.primary'}>
              {formatPhoneWithPattern(profile.contactPhone)}
            </Typography>
          </Stack>
        )}

        {profile.contactEmail && (
          <Stack direction={'row'} spacing={2} alignItems={'center'}>
            <MailOutline fontSize={'small'} />
            <Typography variant={'small'} color={'text.primary'}>
              {profile.contactEmail}
            </Typography>
          </Stack>
        )}

        <Typography variant={'small'} color={'text.primary'}>
          {profile.companyBackground}
        </Typography>
      </Stack>
    </StyledCard>
  );
};
