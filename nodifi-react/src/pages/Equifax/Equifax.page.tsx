import { LayoutGrid, NavigationCard, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { EquifaxReportTypeMap, LenderResultsLogo } from '@/constants';
import { useCurrentUser } from '@/hooks';
import { Box, Button, Typography } from '@mui/material';
import { useMemo } from 'react';

export const EquifaxPage = () => {
  const { data: currentUser, isSuccess: isCurrentUserSuccess } = useCurrentUser();
  const canUseEquifax = useMemo(() => currentUser?.user.defaultGroup?.canUseEquifax, [currentUser?.user]);

  if (!isCurrentUserSuccess) return null;

  return (
    <PageContainer>
      <PageHeader>
        <PageTitle
          logo={{
            src: LenderResultsLogo.equifax,
            alt: 'Equifax',
          }}
        />
      </PageHeader>
      <PageContent spacing={2}>
        <Typography variant="h2">Welcome to Equifax Tools!</Typography>
        <Typography variant="h4" color="text.secondary" mb={3}>
          This feature is not currently enabled for your account.
        </Typography>
        <Typography variant="h3">How to enable access</Typography>
        <Typography variant="label">
          To get access to Equifax reports with your portal a group owner needs to accept the terms and conditions for
          this feature. Once enabled all staff under your account will have access to run Equifax reports and access
          reports run by other users under your account.
        </Typography>
        <Box>
          <Button
            data-testid={`page-enable-equifax-button`}
            component="button"
            variant="contained"
            sx={{ gap: 1 }}
            color="primary"
          >
            <Typography variant="button">Enable Equifax</Typography>
          </Button>
        </Box>
        <Typography variant="h3">Reports</Typography>
        <Typography variant="label">Once enabled you will have access to the following reports.</Typography>
        <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
          {EquifaxReportTypeMap.map((report) => (
            <NavigationCard
              {...report}
              key={report.title}
              disabled={!canUseEquifax}
              sx={{
                height: '100%',
              }}
            />
          ))}
        </LayoutGrid>
      </PageContent>
    </PageContainer>
  );
};
