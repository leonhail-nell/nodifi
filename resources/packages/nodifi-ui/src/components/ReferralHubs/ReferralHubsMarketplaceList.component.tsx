import MailOutline from '@mui/icons-material/MailOutline';
import Phone from '@mui/icons-material/Phone';
import { Box, Card, CardProps, Stack, Typography, alpha, styled } from '@mui/material';
import { TypeOfEnumsReferralHubsReferralHubAgreementStatus } from '@nodifi/types';
import { formatPhoneWithPattern } from '@nodifi/utils';
import { marked } from 'marked';
import { useState } from 'react';
import { Link } from 'react-router-dom';
import { ReferralHubDefaultFilter } from '../../constants';
import { useDebounce, useGetReferralHubs } from '../../hooks';
import { TypeofReferralHubFilter } from '../../types';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { PageLoader } from '../common/Page/PageLoader';
import { AgreementStatusChip } from './AgreementStatusChip.component';
import { ReferralHubSearchFilter } from './ReferralHubSearchFilter.component';

interface ReferralHubNavigationCardProps {
  logo: string;
  name: string;
  phone: string | null;
  email: string | null;
  description: string;
  fees: App.ReferralHubs.Data.ReferralFees.ReferralFeeData[];
  agreementStatus?: TypeOfEnumsReferralHubsReferralHubAgreementStatus;
}

const StyledCard = styled(Card)<CardProps>(({ theme }) => ({
  transitionProperty: 'all',
  transitionDuration: `${theme.transitions.duration.short}ms`,
  transitionTimingFunction: theme.transitions.easing.easeInOut,
  cursor: 'pointer',
  '&:hover': {
    borderColor: theme.palette.primary.main,
    backgroundColor: alpha(theme.palette.primary.main, 0.04),
  },
  '& .MuiCardContent-root': {
    '&:last-child': {
      paddingBottom: '16px',
    },
  },
  height: '100%',
}));

export const ReferralHubNavigationCard = ({
  logo,
  name,
  phone,
  email,
  description,
  fees,
  agreementStatus,
  ...rest
}: ReferralHubNavigationCardProps) => {
  return (
    <StyledCard variant={'outlined'} {...rest}>
      <Stack spacing={2} p={3}>
        {agreementStatus && <AgreementStatusChip agreementStatus={agreementStatus} hideTerminatedStatus />}
        <Stack spacing={2} alignItems={'start'}>
          {logo && (
            <div
              style={{
                display: 'flex',
                marginTop: '2rem',
                marginBottom: '1.5rem',
                alignItems: 'center',
                width: '100%',
              }}
            >
              <Box
                component="img"
                maxWidth={'70%'}
                maxHeight={50}
                src={logo}
                alt={`referralHub-${name}`}
                loading="lazy"
              />
            </div>
          )}
          <Typography variant={'body2'}>{name}</Typography>
          <LayoutGrid spacing={1} breakPoints={{ xs: 12, md: 6 }} width={'100%'}>
            {fees.map((fee, index) => (
              <KeyValue key={`fee-${index}`} keyText={fee.loanType} valueText={fee.description} />
            ))}
          </LayoutGrid>
          <Stack spacing={1}>
            {phone && (
              <Stack direction={'row'} spacing={2} alignItems={'center'}>
                <Phone fontSize={'small'} />
                <Typography variant={'small'} color={'text.primary'}>
                  {formatPhoneWithPattern(phone)}
                </Typography>
              </Stack>
            )}
            {email && (
              <Stack direction={'row'} spacing={2} alignItems={'center'}>
                <MailOutline fontSize={'small'} />
                <Typography variant={'small'} color={'text.primary'}>
                  {email}
                </Typography>
              </Stack>
            )}
          </Stack>
          <Typography
            variant={'small'}
            dangerouslySetInnerHTML={{ __html: marked.parse(description) }}
            sx={{ whiteSpace: 'break-spaces', color: (theme) => theme.palette.text.primary }}
          />
        </Stack>
      </Stack>
    </StyledCard>
  );
};

export const ReferralHubsMarketplaceList = () => {
  const [filter, setFilter] = useState<TypeofReferralHubFilter>(ReferralHubDefaultFilter);

  const debouncedFilterState = useDebounce(filter, 500);

  const { items, isFetching, isSuccess } = useGetReferralHubs({
    ...debouncedFilterState,
    perPage: 10,
  });

  return (
    <Stack spacing={2}>
      <PageLoader isLoading={isFetching} />

      <ReferralHubSearchFilter filter={filter} onChange={(filter) => setFilter(filter)} />

      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, xl: 4 }}>
        {isSuccess && items.length ? (
          items.map((referralHub) => (
            <Link key={`referralHub-${referralHub.id}`} to={`${referralHub.id}/agreement`}>
              <ReferralHubNavigationCard
                name={referralHub.name}
                logo={referralHub.logoPath || ''}
                description={referralHub.description}
                agreementStatus={referralHub.agreementStatus}
                fees={referralHub.fees}
                phone={referralHub.phone}
                email={referralHub.email}
              />
            </Link>
          ))
        ) : (
          <Typography>No Records Found</Typography>
        )}
      </LayoutGrid>
    </Stack>
  );
};
