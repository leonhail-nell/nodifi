import { paths } from '@/routes/paths';
import Add from '@mui/icons-material/Add';
import PeopleOutlined from '@mui/icons-material/PeopleOutlined';
import PersonOutlined from '@mui/icons-material/PersonOutlined';
import { Stack, Tab, Tabs, Typography } from '@mui/material';
import { NodifiInsights, NodifiInsightsItem } from '@nodifi/insights';
import { InsightsEnumsInsightType } from '@nodifi/types';
import {
  AssetsAndLiabilitiesTable,
  InsightsThemeProvider,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PageTitleProps,
  useApplicants,
  useAssetsAndLiabilities,
  useCreateLiability,
  useDownloadPersonStatementOfPosition,
  useFeatureAccess,
  useNotifications,
} from '@nodifi/ui';
import { startCase } from 'lodash';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { Link, useMatch, useNavigate, useParams } from 'react-router-dom';

const AssetsAndLiabilitiesIndex = () => {
  const { application, person } = useParams();
  const {
    data: assetsAndLiabilities,
    isFetching,
    isSuccess,
  } = useAssetsAndLiabilities(application, { useErrorBoundary: true });
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { mutate: downloadPersonPdf } = useDownloadPersonStatementOfPosition();
  const { data: applicants, isSuccess: isSuccessApplicants } = useApplicants(application, { useErrorBoundary: true });
  const { mutate: addLiability } = useCreateLiability();
  const [currentTab, setCurrentTab] = useState<string | false>(person ?? false);
  const { isAccessible } = useFeatureAccess();

  const isHouseholdRoutes = useMatch('/v2/applications/:application/individual/assets-and-liabilities/household/*');

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Add',
        onClick: () => {
          if (currentTab === 'household') {
            return navigate(
              paths.applications.application.individual.assetsAndLiabilities.household.create.href(application)
            );
          }

          return navigate(
            paths.applications.application.individual.assetsAndLiabilities.person.create.href(application, currentTab)
          );
        },
        icon: Add,
        variant: 'contained',
      },
    ];
  }, [currentTab, application, navigate]);

  const handleAcceptInsight = useCallback(
    (insight?: NodifiInsightsItem) => {
      if (!application || !insight) return;

      addLiability({
        application,
        data: {
          assignedTo: [insight.forId],
          assignedToKind: '4-1',
          kind: insight.items.find((i) => i.label === 'liability')?.value || '',
          description: '',
          amountOwing: insight.items.find((i) => i.label === 'amount')?.value || '',
          creditLimit: '',
          amountFinanced: '',
          financialInstitution: insight.items.find((i) => i.label === 'financialInstitution')?.value || null,
          otherInstitution: insight.items.find((i) => i.label === 'otherInstitution')?.value || '',
          toBePaidOut: null,
          paymentAmount: '',
          paymentFrequency: null,
        },
      });
    },
    [application, addLiability]
  );

  useEffect(() => {
    if (isSuccessApplicants && !person && applicants.length > 1) {
      return setCurrentTab('household');
    }

    if (person) {
      setCurrentTab(person);
    }
  }, [isSuccessApplicants, applicants, person]);

  const handleClickRow = useCallback(
    (id: string, kind: string) => {
      if (isHouseholdRoutes) {
        return navigate(
          paths.applications.application.individual.assetsAndLiabilities.household.asset.kind.edit.href(
            application,
            id,
            kind
          )
        );
      }

      navigate(
        paths.applications.application.individual.assetsAndLiabilities.person.asset.kind.edit.href(
          application,
          person,
          id,
          kind
        )
      );
    },
    [isHouseholdRoutes, navigate, person, application]
  );

  const handleGeneratePdf = useCallback(async () => {
    if (!application || (!isHouseholdRoutes && !person)) {
      return;
    }

    downloadPersonPdf(
      { application, person },
      {
        onError: () => addNotification({ title: 'Failed to download PDF', severity: 'error' }),
      }
    );
  }, [addNotification, application, downloadPersonPdf, isHouseholdRoutes, person]);

  const data = useMemo(
    () =>
      isHouseholdRoutes
        ? assetsAndLiabilities?.household
        : (isSuccess && Object.values(assetsAndLiabilities).find((personData) => personData?.id === person)) || null,
    [isHouseholdRoutes, isSuccess, assetsAndLiabilities, person]
  );

  if (isFetching && !isSuccess) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="Assets & Liabilities" actions={pageActions} />
      </PageHeader>

      <PageContent spacing={3}>
        <Stack
          direction={'row'}
          justifyContent={'space-between'}
          sx={{
            borderBottom: 1,
            borderColor: 'divider',
            backgroundColor: 'white',
          }}
        >
          <Tabs value={currentTab} onChange={(_, value) => setCurrentTab(value)}>
            {isSuccess && applicants && applicants?.length > 1 && (
              <Tab
                key={'household'}
                label={
                  <Stack direction={'row'} alignItems={'center'} spacing={1}>
                    <PeopleOutlined />

                    <Stack alignItems={'self-start'} width={'100%'}>
                      <Typography align={'left'} variant={'body2'} width={'100%'} noWrap>
                        Household
                      </Typography>
                    </Stack>
                  </Stack>
                }
                component={Link}
                to={paths.applications.application.individual.assetsAndLiabilities.household.href(application)}
                value={'household'}
              />
            )}
            {applicants?.map((applicant) => (
              <Tab
                key={applicant.id}
                label={
                  <Stack direction={'row'} alignItems={'center'} spacing={1}>
                    <PersonOutlined />

                    <Stack alignItems={'self-start'} width={'100%'}>
                      <Typography align={'left'} variant={'body2'} width={'100%'} noWrap textTransform={'capitalize'}>
                        {startCase(applicant.entity.name)}
                      </Typography>
                      {applicant.kind && (
                        <Typography align={'left'} variant={'caption'} width={'100%'} noWrap>
                          {applicant.kind.name}
                        </Typography>
                      )}
                    </Stack>
                  </Stack>
                }
                component={Link}
                to={paths.applications.application.individual.assetsAndLiabilities.person.href(
                  application,
                  applicant.entity.id
                )}
                value={applicant.entity.id}
              />
            ))}
          </Tabs>
        </Stack>

        {isAccessible('applicationInsights') && (
          <InsightsThemeProvider>
            <NodifiInsights
              tooltip="Credit account insights from Equifax Data and bank statement data from Illion"
              application={application}
              filter={(insight) => (!isHouseholdRoutes ? insight?.forId === person : true)}
              config={[
                {
                  type: InsightsEnumsInsightType.Account,
                  onAccept: handleAcceptInsight,
                  items: [
                    {
                      fieldId: 'liability',
                    },
                    {
                      fieldId: 'financialInstitution',
                    },
                    {
                      fieldId: 'amount',
                    },
                  ],
                },
              ]}
            />
          </InsightsThemeProvider>
        )}

        <AssetsAndLiabilitiesTable
          key={data?.id}
          assetsLiabilities={data}
          onClickRow={handleClickRow}
          onDownload={handleGeneratePdf}
          showOwners
        />
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate(paths.applications.application.individual.expenses.href(application)),
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate(paths.applications.application.individual.income.href(application)),
        }}
      />
    </PageContainer>
  );
};

export default AssetsAndLiabilitiesIndex;
