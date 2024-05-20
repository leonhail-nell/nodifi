import { PageContainer, PageHeader, PageTitle } from '@/components';
import { Add } from '@mui/icons-material';
import { Stack, Tab, Tabs, Typography } from '@mui/material';
import startCase from 'lodash/startCase';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { Link, Outlet, useLoaderData, useParams } from 'react-router-dom';

export const PeopleLayout = () => {
  const { person } = useParams();
  const [tabValue, setCurrentTab] = useState<string | false>(person ?? false);
  const applicants = useLoaderData() as App.ApplicationForms.RoleTree.Data.Responses.NodeData[];

  const canAddApplicant = useMemo(() => applicants.length < 2, [applicants.length]);

  const checkApplicantExists = useCallback(
    (person: string | false) => applicants.find((applicant) => applicant.entity.id === person)?.entity.id ?? false,
    [applicants]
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
            {applicants.map((applicant) => (
              <Tab
                key={applicant.id}
                label={
                  <Stack alignItems={'self-start'}>
                    <Typography color={'inherit'}>{startCase(applicant.entity.name)}</Typography>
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

        <Outlet context={[setCurrentTab]} />
      </Stack>
    </PageContainer>
  );
};
