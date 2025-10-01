import { ApplicationHomeNavButton } from '@/components/Application/ApplicationHomeNavButton.component';
import { BankStatementNavButton } from '@/components/Application/BankStatementNavButton.component';
import { NavigationBack } from '@/components/common/NavigationBack.component';
import { useCustomerIndividualApplication } from '@/hooks/useCustomerIndividualApplication';
import { useSubmitCustomerApplication } from '@/hooks/useSubmitCustomerApplication';
import { paths } from '@/routes/paths';
import AttachMoney from '@mui/icons-material/AttachMoney';
import HouseOutlined from '@mui/icons-material/HouseOutlined';
import InfoOutlined from '@mui/icons-material/InfoOutlined';
import Portrait from '@mui/icons-material/Portrait';
import ReceiptOutlined from '@mui/icons-material/ReceiptOutlined';
import { Alert, alpha, Button, ButtonBase, Chip, Divider, Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import {
  LayoutGrid,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  StyledCard,
  useNavigation,
  useNotifications,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';

const IndividualApplicationHome = () => {
  const navigate = useNavigate();
  const { application } = useParams();
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () => navigate(paths.applications.href()),
    navigateLabel: 'Applications',
  });
  const { data: applicationData } = useCustomerIndividualApplication(application);
  const { mutate: submitApplication, isPending } = useSubmitCustomerApplication();
  const { addNotification } = useNotifications();

  const formattedCreatedDate = useMemo(
    () =>
      applicationData?.createdAt
        ? new Date(applicationData.createdAt).toLocaleDateString('en-US', {
            month: 'long',
            year: 'numeric',
          })
        : null,
    [applicationData?.createdAt]
  );

  const handleSubmitApplication = () => {
    if (!application) {
      console.error('Application ID is missing. Cannot submit application.');
      return;
    }
    submitApplication(application, {
      onSuccess: () =>
        addNotification({
          severity: 'success',
          title: 'Application submitted successfully.',
        }),
      onError: () =>
        addNotification({
          severity: 'error',
          title: 'An error occurred while submitting your application. Please try again.',
        }),
    });
  };

  const hasBankStatementRequests = useMemo(() => {
    return applicationData?.bankStatementRequests && applicationData.bankStatementRequests.length > 0;
  }, [applicationData?.bankStatementRequests]);

  if (!application || !applicationData) {
    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'md'}>
      <PageHeader marginBottom={4}>
        <NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />

        <Stack
          direction={{ xs: 'column', sm: 'row' }}
          justifyContent={'space-between'}
          alignItems={{ xs: 'flex-start', sm: 'center' }}
          spacing={1}
        >
          <PageTitle title={'Application'} subtitle={formattedCreatedDate} />

          <Stack direction={'row'} spacing={3} alignItems={'center'}>
            <Typography variant={'small'} sx={(theme) => ({ color: theme.palette.text.secondary })}>
              # {applicationData.id}
            </Typography>

            <Chip
              label={t(`clientPortal.application.status`, applicationData.status)}
              color={'info'}
              variant={'light'}
            />
          </Stack>
        </Stack>
      </PageHeader>

      <PageContent spacing={2}>
        {applicationData.factFindLocked && (
          <Alert severity={'info'} icon={<InfoOutlined fontSize={'small'} />}>
            <Stack>
              Application Locked
              <Typography color={'inherit'}>
                This application is locked and can not be edited at this time, please contact your broker if you need to
                make edits.
              </Typography>
            </Stack>
          </Alert>
        )}

        {applicationData.showFactFind && (
          <Stack spacing={2}>
            <Typography color={'textSecondary'}>
              Once you&apos;ve entered all your information, please be sure to finalise your application by submitting
              it to your broker below.
            </Typography>
            <LayoutGrid breakPoints={{ xs: 12, md: 6 }} spacing={3} justifyItems={'stretch'}>
              {applicationData.applicants?.map((applicant, index) => (
                <StyledCard key={index}>
                  <Stack mb={2} spacing={2} direction={'row'} alignItems={'center'}>
                    <Typography variant="h6">{applicant.entity.name}</Typography>

                    <Typography variant={'body2'} color={'textSecondary'} fontWeight={400}>
                      {applicant.kind.name}
                    </Typography>
                  </Stack>

                  <Typography variant={'small'} fontWeight={600} color={'textSecondary'}>
                    Applications Details
                  </Typography>

                  <Stack divider={<Divider />}>
                    <ApplicationHomeNavButton
                      icon={<Portrait />}
                      label={'Personal Information'}
                      to={paths.applications.application.individual.people.person.href(
                        application,
                        applicant.entity.id
                      )}
                      disabled={applicationData.factFindLocked}
                    />

                    <ApplicationHomeNavButton
                      icon={<AttachMoney />}
                      label={'Income'}
                      to={paths.applications.application.individual.income.person.href(
                        application,
                        applicant.entity.id
                      )}
                      disabled={applicationData.factFindLocked}
                    />
                  </Stack>
                </StyledCard>
              ))}

              {applicationData.applicants?.length && applicationData.applicants.length <= 1 && (
                <ButtonBase
                  to={paths.applications.application.individual.people.create.href(application)}
                  component={Link}
                  disabled={applicationData.factFindLocked}
                  sx={(theme) => ({
                    width: '100%',
                    height: '100%',
                    minHeight: 200,
                    backgroundColor: theme.palette.grey[50],
                    borderRadius: 2,
                    '&:hover': {
                      backgroundColor: alpha(theme.palette.primary.main, 0.04),
                    },
                  })}
                >
                  <Stack justifyContent={'center'} alignItems={'center'}>
                    <Typography fontWeight={500}>Add Applicant</Typography>

                    <Typography fontWeight={500}>Or</Typography>

                    <Typography fontWeight={500}>Non Borrowing Spouse</Typography>
                  </Stack>
                </ButtonBase>
              )}
            </LayoutGrid>

            <Typography variant={'h4'}>Household Details</Typography>

            <Stack
              direction={{ xs: 'column', sm: 'row' }}
              spacing={{ xs: 0, sm: 2 }}
              width={'100%'}
              justifyContent={'stretch'}
              divider={<Divider />}
            >
              <ApplicationHomeNavButton
                icon={<HouseOutlined />}
                label={'Assets & Liabilities'}
                to={paths.applications.application.individual.assetsAndLiabilities.household.href(application)}
                disabled={applicationData.factFindLocked}
              />

              <ApplicationHomeNavButton
                icon={<ReceiptOutlined />}
                label={'Monthly Expenses'}
                to={paths.applications.application.individual.expenses.href(application)}
                disabled={applicationData.factFindLocked}
              />
            </Stack>
          </Stack>
        )}

        {hasBankStatementRequests && (
          <Stack spacing={2}>
            <Typography variant={'h4'}>Bank Statements</Typography>

            <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={3}>
              <Stack spacing={1}>
                <Typography color={'textSecondary'} variant={'small'}>
                  As part of the application process we need to collect bank statements as supporting documents in order
                  to assess your loan application and gain a full picture of your recent finances.
                </Typography>

                <Typography color={'textSecondary'} variant={'small'}>
                  To upload your statements please select who’s statements you are uploading from the options shown.
                </Typography>

                <Typography color={'textSecondary'} variant={'small'}>
                  Bank statements are collected through our online portal with this service provided in partnership with
                  Illion Open Banking solutions at no cost to you.
                </Typography>
              </Stack>

              <Stack spacing={1} divider={<Divider />}>
                {applicationData.bankStatementRequests.map((request) => (
                  <BankStatementNavButton
                    key={request.id}
                    routePath={paths.applications.application.individual.bankStatements.hash.href(
                      application,
                      request.hash
                    )}
                    bankStatementRequest={request}
                  />
                ))}
              </Stack>
            </LayoutGrid>
          </Stack>
        )}

        {!applicationData.factFindLocked && applicationData.showFactFind && (
          <Stack alignItems={'center'}>
            <Button
              variant={'contained'}
              size={'large'}
              sx={{
                width: { xs: '100%' },
                maxWidth: 420,
              }}
              onClick={handleSubmitApplication}
              loading={isPending}
            >
              Submit Application
            </Button>
          </Stack>
        )}
      </PageContent>
    </PageContainer>
  );
};

export default IndividualApplicationHome;
