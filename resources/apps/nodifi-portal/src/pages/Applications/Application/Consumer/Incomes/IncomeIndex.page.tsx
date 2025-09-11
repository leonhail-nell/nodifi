import { paths } from '@/routes/paths';
import { Stack, Tab, Tabs, Typography } from '@mui/material';
import {
  IncomeContent,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  useApplicants,
} from '@nodifi/ui';
import { startCase } from 'lodash';
import { useCallback, useEffect, useState } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';

const IncomeIndex = () => {
  const navigate = useNavigate();
  const { person, application } = useParams();
  const { data: applicants, isLoading } = useApplicants(application, { useErrorBoundary: true });
  const [tabValue, setCurrentTab] = useState<string | false>(person ?? false);

  const checkApplicantExists = useCallback(
    (person: string | false) => applicants?.find((applicant) => applicant.entity.id === person)?.entity.id ?? false,
    [applicants]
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
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="Income" />
      </PageHeader>

      <PageContent height={'auto'} flexGrow={1} spacing={3}>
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
                to={paths.applications.application.individual.income.person.href(application, applicant.entity.id)}
                value={applicant.entity.id}
              />
            ))}
          </Tabs>
        </Stack>

        <IncomeContent />
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate(paths.applications.application.individual.assetsAndLiabilities.href(application)),
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate(paths.applications.application.individual.people.href(application)),
        }}
      />
    </PageContainer>
  );
};

export default IncomeIndex;
