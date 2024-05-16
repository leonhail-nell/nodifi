import { LayoutGrid } from '@/components';
import { useGetReferralHubs } from '@/hooks';
import { Card, CardProps, Chip, Typography, alpha, styled } from '@mui/material';
import { Box, Stack } from '@mui/system';
import { Link } from 'react-router-dom';

interface ReferralHubNavigationCardProps {
  logo: string;
  name: string;
  loanTypes: string[];
  description: string;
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
  hasAgreement = false,
  ...rest
}: ReferralHubNavigationCardProps) => {
  return (
    <StyledCard variant={'outlined'} {...rest}>
      <Stack spacing={2} p={3}>
        {hasAgreement && (
          <Box marginBottom={2}>
            <Chip label={'Agreement Active'} color={'success'} variant={'light'} size={'small'} />
          </Box>
        )}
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
          <Typography variant={'small'} color={(theme) => theme.palette.text.primary}>
            {description}
          </Typography>
        </Stack>
      </Stack>
    </StyledCard>
  );
};

export const ReferralHubsMarketplaceList = () => {
  const { items, isSuccess } = useGetReferralHubs({ perPage: 6 });

  return (
    <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
      {isSuccess &&
        items.map((referralHub) => (
          <Link key={`referralHub-${referralHub.id}`} to={`${referralHub.id}`}>
            <ReferralHubNavigationCard
              name={referralHub.name}
              logo={referralHub.logoPath || ''}
              loanTypes={referralHub.loanTypes}
              description={referralHub.description}
              hasAgreement={referralHub.hasAgreement}
            />
          </Link>
        ))}
    </LayoutGrid>
  );
};
