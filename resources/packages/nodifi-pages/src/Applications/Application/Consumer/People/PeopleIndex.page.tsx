import Add from '@mui/icons-material/Add';
import { Button, Stack, Tab, Tabs, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  EquifaxThemeProvider,
  Modal,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PeopleContent,
  useApplicants,
  useApplication,
  useApplicationType,
  useEquifaxIntegration,
  useOrphanEntities,
} from '@nodifi/ui';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { Link, useNavigate, useParams } from 'react-router';

const PeopleIndex = () => {
  const navigate = useNavigate();
  const { isIndividualForBusiness } = useApplicationType();
  const { application, person } = useParams();
  const [tabValue, setCurrentTab] = useState<string | false>(person ?? false);
  const { data: applicants } = useApplicants(application);
  const { data: applicationData } = useApplication(application);
  const { data: orphans } = useOrphanEntities(application);
  const { handleOpenEquifaxDrawer, showEquifaxButton } = useEquifaxIntegration(Modal.EquifaxPersonReportDrawer);

  const canAddApplicant = useMemo(
    () => applicants && applicants?.length < 2 && !applicationData?.isCommercial,
    [applicants, applicationData?.isCommercial]
  );

  const checkApplicantExists = useCallback(
    (person: string | false) => applicants?.find((applicant) => applicant.entity.id === person)?.entity.id ?? false,
    [applicants]
  );

  useEffect(() => {
    if (person) {
      setCurrentTab(person);
    }
  }, [person]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle
          title={'People'}
          endAdornment={
            <Stack direction={'row'} spacing={1} sx={{ marginTop: { xs: 1, md: 0 } }}>
              {orphans && orphans.length > 0 && (
                <Button
                  variant="light"
                  color="info"
                  onClick={() => navigate(paths.applications.application.individual.people.orphans.href(application))}
                >
                  <Typography variant="button">{`${orphans.length} Orphans`}</Typography>
                </Button>
              )}

              {showEquifaxButton && (
                <EquifaxThemeProvider>
                  <Button variant={'contained'} onClick={handleOpenEquifaxDrawer}>
                    Equifax Reports
                  </Button>
                </EquifaxThemeProvider>
              )}
            </Stack>
          }
        />
      </PageHeader>

      <PageContent height={'auto'} spacing={3}>
        <Stack
          direction="row"
          justifyContent="space-between"
          sx={{
            borderBottom: 1,
            borderColor: 'divider',
            backgroundColor: 'white',
          }}
        >
          <Tabs
            value={checkApplicantExists(tabValue)}
            onChange={(_, value) =>
              paths.applications.application.individual.people.create.path !== value ? setCurrentTab(value) : true
            }
          >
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
                to={paths.applications.application.individual.people.person.href(application, applicant.entity.id)}
                value={applicant.entity.id}
              />
            ))}
            {canAddApplicant && (
              <Tab
                component={Link}
                to={paths.applications.application.individual.people.create.href(application)}
                value={paths.applications.application.individual.people.create.path}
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

        <PeopleContent />
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate(paths.applications.application.individual.income.href(application)),
        }}
        {...(!isIndividualForBusiness && {
          tertiaryAction: {
            text: 'Back',
            onClick: () =>
              navigate(paths.applications.application.individual.preferencesAndPriorities.href(application)),
          },
        })}
      />
    </PageContainer>
  );
};

export default PeopleIndex;
