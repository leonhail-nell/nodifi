import Add from '@mui/icons-material/Add';
import { Stack, Tab, Tabs, Typography } from '@mui/material';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { Link, Outlet, useParams } from 'react-router-dom';
import { PageContainer, PageHeader, PageTitle } from '../../../components';
import { useApplicants, useApplication } from '../../../hooks';

export const PeopleLayout = () => {
  const { application, person } = useParams();
  const [tabValue, setCurrentTab] = useState<string | false>(person ?? false);
  const { data: applicants, isSuccess, isFetching } = useApplicants(application);
  const { data: applicationData } = useApplication(application);

  const canAddApplicant = useMemo(
    () => applicants && applicants?.length < 2 && !applicationData?.isCommercial,
    [applicants, applicationData?.isCommercial]
  );

  const checkApplicantExists = useCallback(
    (person: string | false) => {
      const applicant = applicants?.find((applicant) => applicant.entity.id === person)?.entity.id ?? false;

      if (!applicant && isSuccess && !isFetching) {
        throw new Error('Applicant not found.');
      }

      return applicant;
    },
    [applicants, isFetching, isSuccess]
  );

  useEffect(() => {
    if (person) {
      setCurrentTab(person);
    }
  }, [person]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="People" />
      </PageHeader>

      <Stack height={'auto'} spacing={3}>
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
                      {applicant.entity.name}
                    </Typography>
                    {applicant.kind && <Typography color={'inherit'}>{applicant.kind.name}</Typography>}
                  </Stack>
                }
                component={Link}
                to={`../${applicant.entity.id}`}
                value={applicant.entity.id}
              />
            ))}
            {canAddApplicant && (
              <Tab
                component={Link}
                to={`../create`}
                label={
                  <Stack spacing={0.5} direction={'row'}>
                    <Add />
                    <Typography color={'inherit'}>Person</Typography>
                  </Stack>
                }
              />
            )}
          </Tabs>
        </Stack>

        <Outlet />
      </Stack>
    </PageContainer>
  );
};
