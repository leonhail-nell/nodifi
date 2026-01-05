import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { ApplicationFormsEnquiryEnumsCommercialEntityType } from '@nodifi/types';
import {
  AccordionSelector,
  AccordionSelectorItem,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  useAvailableBorrowers,
  useCreateScenarioEntity,
  useNotifications,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router';

const CreateScenarioEntity = () => {
  const { application, scenario } = useParams();
  const {
    data: borrowers,
    isLoading: isLoadingBusinesses,
    isSuccess: isSuccessBusinesses,
  } = useAvailableBorrowers(application, scenario, {
    throwOnError: true,
  });
  const { mutate: createScenarioEntity, isPending: isCreatingScenarioEntity } = useCreateScenarioEntity();
  const navigate = useNavigate();
  const { addNotification } = useNotifications();

  const groupedBorrowers = useMemo(() => {
    if (!borrowers) return [];

    const individuals = borrowers.filter(
      (borrower) =>
        borrower.entityType === ApplicationFormsEnquiryEnumsCommercialEntityType.Individual ||
        borrower.entityType === ApplicationFormsEnquiryEnumsCommercialEntityType.SoleTrader
    );

    const organisations = borrowers.filter(
      (borrower) =>
        borrower.entityType !== ApplicationFormsEnquiryEnumsCommercialEntityType.Individual &&
        borrower.entityType !== ApplicationFormsEnquiryEnumsCommercialEntityType.SoleTrader
    );

    return [
      ...(organisations.length > 0
        ? [
            {
              id: 'organisations',
              label: 'Organisations',
              value: null,
              children: organisations.map((borrower) => ({
                id: borrower.id,
                label: borrower.name,
                value: {
                  ...borrower,
                  entityType: ApplicationFormsEnquiryEnumsCommercialEntityType.Company,
                },
              })),
            },
          ]
        : []),
      ...(individuals.length > 0
        ? [
            {
              id: 'individuals',
              label: 'Individuals',
              value: null,
              children: individuals.map((borrower) => ({
                id: borrower.id,
                label: borrower.name,
                value: {
                  ...borrower,
                  entityType: ApplicationFormsEnquiryEnumsCommercialEntityType.Individual,
                },
              })),
            },
          ]
        : []),
    ];
  }, [borrowers]);

  const handleOnClick = useCallback(
    (item: AccordionSelectorItem<App.ApplicationForms.Data.Responses.BorrowerData | null>) => {
      createScenarioEntity(
        {
          application,
          scenario,
          businessId:
            item.value?.entityType === ApplicationFormsEnquiryEnumsCommercialEntityType.Company ? item.id : '',
          personId:
            item.value?.entityType === ApplicationFormsEnquiryEnumsCommercialEntityType.Individual ? item.id : '',
        },
        {
          onSuccess: (scenarioEntity) =>
            navigate(
              paths.applications.application.commercial.scenarios.scenario.entity.facilities.href(
                application,
                scenario,
                scenarioEntity.id
              )
            ),
          onError: () => {
            addNotification({
              title: 'Failed to create scenario borrowing entity.',
              severity: 'error',
            });
          },
        }
      );
    },
    [addNotification, application, createScenarioEntity, navigate, scenario]
  );

  if (isLoadingBusinesses || !isSuccessBusinesses || isCreatingScenarioEntity) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size="xs" disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={
            <NavigationBack
              to={paths.applications.application.commercial.scenarios.scenario.href(application, scenario)}
              label="Back"
            />
          }
          title="Add Borrower"
        />
      </PageHeader>

      <PageContent pb={0}>
        <AccordionSelector items={groupedBorrowers} onClick={handleOnClick} />
      </PageContent>
    </PageContainer>
  );
};

export default CreateScenarioEntity;
