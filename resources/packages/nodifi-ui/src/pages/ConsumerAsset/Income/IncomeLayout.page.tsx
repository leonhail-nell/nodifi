import { PageContainer, PageHeader, PageLoader, PageTitle, PageTitleProps } from '@/components';
import { useApplicants } from '@/hooks';
import { PrintOutlined } from '@mui/icons-material';
import { Stack, Tab, Tabs, Typography } from '@mui/material';
import startCase from 'lodash/startCase';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { Link, Outlet, useParams } from 'react-router-dom';

export const IncomeLayout = () => {
  const { person, application } = useParams();
  const { data: applicants, isLoading } = useApplicants(application, { useErrorBoundary: true });
  const [tabValue, setCurrentTab] = useState<string | false>(person ?? false);

  const checkApplicantExists = useCallback(
    (person: string | false) => applicants?.find((applicant) => applicant.entity.id === person)?.entity.id ?? false,
    [applicants]
  );

  const pageActions = useMemo(
    (): PageTitleProps['actions'] => [
      {
        label: 'Print',
        icon: PrintOutlined,
        variant: 'light',
        onClick: () => undefined,
        disabled: true,
      },
    ],
    []
  );

  useEffect(() => {
    if (person) {
      setCurrentTab(person);
    }
  }, [person]);

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="Income" actions={pageActions} />
      </PageHeader>

      <Stack height={'auto'} flexGrow={1} spacing={3}>
        <Stack
          direction="row"
          justifyContent="space-between"
          sx={{
            borderBottom: 1,
            borderColor: 'divider',
            backgroundColor: 'white',
          }}
        >
          <Tabs value={checkApplicantExists(tabValue)} onChange={(_, value) => setCurrentTab(value)}>
            {applicants?.map((applicant) => (
              <Tab
                key={applicant.id}
                label={
                  <Stack alignItems={'self-start'}>
                    <Typography color={'inherit'} textTransform={'capitalize'}>
                      {startCase(applicant.entity.name)}
                    </Typography>
                    {applicant.kind && <Typography color={'inherit'}>{applicant.kind.name}</Typography>}
                  </Stack>
                }
                component={Link}
                to={`../${applicant.entity.id}`}
                value={applicant.entity.id}
              />
            ))}
          </Tabs>
        </Stack>

        <Outlet />
      </Stack>
    </PageContainer>
  );
};
