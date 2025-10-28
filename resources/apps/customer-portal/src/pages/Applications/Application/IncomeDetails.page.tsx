import { NavigationBack } from '@/components/common/NavigationBack.component';
import { IncomesEmpty } from '@/components/Income/IncomesEmpty.component';
import { IncomesIndex } from '@/components/Income/IncomesIndex.component';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import {
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useApplicants,
  useApplicationType,
  useIncomes,
  useNavigation,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

const IncomeDetails = () => {
  const navigate = useNavigate();
  const { application, structure, node: nodeId, person } = useParams();
  const { isBusiness } = useApplicationType();
  const { data: incomeData, isFetching } = useIncomes(application, person, { useErrorBoundary: true });
  const { data: applicants } = useApplicants(application);

  const navigateBack = useCallback(() => {
    if (!application) {
      console.error('No application ID found');
      return '';
    }
    if (isBusiness && structure && nodeId) {
      return navigate(
        paths.applications.application.business.entities.structure.node.details.href(application, structure, nodeId)
      );
    }
    return navigate(paths.applications.application.individual.href(application));
  }, [application, isBusiness, structure, nodeId, navigate]);

  const isSecondApplicant = useMemo(() => {
    if (!applicants || !person) return false;
    const personIndex = applicants.findIndex((applicant) => applicant.entity.id === person);
    return personIndex === 1;
  }, [applicants, person]);

  const handleNext = useCallback(() => {
    if (!application) {
      console.error('No application ID found');
      return '';
    }

    if (isBusiness && structure && nodeId) {
      return navigate(
        paths.applications.application.business.entities.structure.node.assetsAndLiabilities.href(
          application,
          structure,
          nodeId
        )
      );
    }

    if (isSecondApplicant || isBusiness) {
      return navigate(paths.applications.application.individual.assetsAndLiabilities.household.href(application));
    }

    return (applicants?.length ?? 0) === 2
      ? navigate(
          paths.applications.application.individual.people.person.href(application, applicants?.at(1)?.entity?.id || '')
        )
      : navigate(paths.applications.application.individual.people.create.href(application));
  }, [application, isBusiness, structure, nodeId, isSecondApplicant, applicants, navigate]);

  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: navigateBack,
    navigateLabel: isBusiness ? 'Entity Overview' : 'Application',
  });

  const hasIncome = useMemo(
    () => (incomeData?.currentIncomes?.length ?? 0) > 0 || (incomeData?.previousIncomes?.length ?? 0) > 0,
    [incomeData]
  );

  const handleAddIncome = useCallback(() => {
    if (!application || !person || (isBusiness && (!structure || !nodeId))) {
      console.error('No application ID, person ID or required structure, node ID found');
      return;
    }

    navigate(
      isBusiness && structure && nodeId
        ? paths.applications.application.business.entities.structure.node.income.person.create.href(
            application,
            structure,
            nodeId,
            person
          )
        : paths.applications.application.individual.income.create.href(application, person)
    );
  }, [application, person, navigate, isBusiness, structure, nodeId]);

  const handleEditIncome = useCallback(
    (incomeId: string) => {
      if (!application || !person || (isBusiness && (!structure || !nodeId))) {
        console.error('No application ID, person ID or required structure, node ID found');
        return;
      }

      navigate(
        isBusiness && structure && nodeId
          ? paths.applications.application.business.entities.structure.node.income.person.edit.href(
              application,
              structure,
              nodeId,
              person,
              incomeId
            )
          : paths.applications.application.individual.income.edit.href(application, person, incomeId)
      );
    },
    [application, person, navigate, isBusiness, structure, nodeId]
  );

  if (!application || !person) {
    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'lg'}>
      <PageHeader>
        <NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />

        <PageTitle title={'Income & Employment History'} subtitle={incomeData?.name} />
      </PageHeader>

      <PageContent isLoading={isFetching}>
        {hasIncome ? (
          <IncomesIndex incomeData={incomeData} onAddIncome={handleAddIncome} onEditIncome={handleEditIncome} />
        ) : (
          <IncomesEmpty onAddIncome={handleAddIncome} />
        )}
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: handleNext,
        }}
      />
    </PageContainer>
  );
};

export default IncomeDetails;
