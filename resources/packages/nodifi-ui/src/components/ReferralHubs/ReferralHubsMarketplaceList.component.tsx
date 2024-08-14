import { KeyValue, LayoutGrid, PageLoader } from '@/components';
import { useGetReferralHubs } from '@/hooks';
import { Box, Card, CardProps, Chip, Stack, Typography, alpha, styled } from '@mui/material';
import { marked } from 'marked';
import { Link } from 'react-router-dom';

interface ReferralHubNavigationCardProps {
  logo: string;
  name: string;
  loanTypes: string[];
  description: string;
  fees: App.ReferralHubs.Data.ReferralFees.ReferralFeeData[];
  hasAgreement?: boolean;
}

const StyledCard = styled(Card)<CardProps>(({ theme }) => ({
  transitionProperty: 'all',
  transitionDuration: `${theme.transitions.duration.short}ms`,
  transitionTimingFunction: theme.transitions.easing.easeInOut,
  cursor: 'pointer',
  '&:hover': {
    borderColor: theme.palette.primary.main,
    backgorundColor: alpha(theme.palette.primary.main, 0.04),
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
  loanTypes,
  description,
  fees,
  hasAgreement = false,
  ...rest
}: ReferralHubNavigationCardProps) => {
  return (
    <StyledCard variant={'outlined'} {...rest}>
      <Stack spacing={2} p={3}>
        {hasAgreement && (
          <Box>
            <Chip
              label={'Agreement Active'}
              size={'small'}
              sx={(theme) => ({
                backgroundColor: theme.palette.success.lighter,
                color: theme.palette.success.main,
              })}
            />
          </Box>
        )}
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
          <Typography variant={'small'} color={(theme) => theme.palette.text.secondary}>
            {loanTypes.join(', ')}
          </Typography>
          <Typography
            variant={'small'}
            color={(theme) => theme.palette.text.primary}
            dangerouslySetInnerHTML={{ __html: marked.parse(description) }}
            sx={{ whiteSpace: 'break-spaces' }}
          />
        </Stack>
      </Stack>
    </StyledCard>
  );
};

export const ReferralHubsMarketplaceList = () => {
  const { items, isFetching, isSuccess } = useGetReferralHubs({ perPage: 6 });

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, xl: 4 }}>
      {isSuccess &&
        items.map((referralHub) => (
          <Link key={`referralHub-${referralHub.id}`} to={`${referralHub.id}`}>
            <ReferralHubNavigationCard
              name={referralHub.name}
              logo={referralHub.logoPath || ''}
              loanTypes={referralHub.loanTypes}
              description={referralHub.description}
              hasAgreement={referralHub.hasAgreement}
              fees={referralHub.fees}
            />
          </Link>
        ))}
    </LayoutGrid>
  );
};
