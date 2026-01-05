import { NavigationBack } from '@/components/common/NavigationBack.component';
import { IncomesEmpty } from '@/components/Income/IncomesEmpty.component';
import { IncomesIndex } from '@/components/Income/IncomesIndex.component';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { TypeOfNodifiEnumValuesIncomeSituation } from '@nodifi/types';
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
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router';

const IncomeDetails = () => {
  const navigate = useNavigate();
  const { application, person } = useValidatedParams(['application', 'person']);
  const { structure, node: nodeId } = useParams();
  const { isBusiness, isIndividualForBusiness } = useApplicationType();
  const { data: incomeData, isFetching } = useIncomes(application, person, { throwOnError: true });
  const { data: applicants } = useApplicants(application);

  const navigateBack = useCallback(() => {
    if (!application) {
      console.error('No application ID found');
      return '';
    }
    if ((isBusiness || isIndividualForBusiness) && structure && nodeId) {
      return navigate(
        isIndividualForBusiness
          ? paths.applications.application.individual.guarantor.roleTree.structure.node.details.href(
              application,
              structure,
              nodeId
            )
          : paths.applications.application.business.entities.structure.node.details.href(application, structure, nodeId)
      );
    }
    return navigate(paths.applications.application.individual.href(application));
  }, [application, isBusiness, structure, nodeId, navigate, isIndividualForBusiness]);

  const isSecondApplicant = useMemo(() => {
    if (!applicants || !person) return false;
    const personIndex = applicants.findIndex((applicant) => applicant.entity.id === person);
    return personIndex === 1;
  }, [applicants, person]);

  const handleNext = useCallback(() => {
    if ((isBusiness || isIndividualForBusiness) && structure && nodeId) {
      return navigate(
        isIndividualForBusiness
          ? paths.applications.application.individual.guarantor.roleTree.structure.node.assetsAndLiabilities.href(
              application,
              structure,
              nodeId
            )
          : paths.applications.application.business.entities.structure.node.assetsAndLiabilities.href(
              application,
              structure,
              nodeId
            )
      );
    }

    if (isSecondApplicant || isIndividualForBusiness) {
      return navigate(paths.applications.application.individual.assetsAndLiabilities.household.href(application));
    }

    return (applicants?.length ?? 0) === 2
      ? navigate(
          paths.applications.application.individual.people.person.href(application, applicants?.at(1)?.entity?.id || '')
        )
      : navigate(paths.applications.application.individual.href(application));
  }, [isBusiness, structure, nodeId, isSecondApplicant, applicants, navigate, application, isIndividualForBusiness]);

  const backLabel = useMemo(() => {
    if ((isBusiness || isIndividualForBusiness) && structure && nodeId) {
      return isIndividualForBusiness ? 'Guarantor Overview' : 'Entity Overview';
    }
    return 'Application';
  }, [isBusiness, structure, nodeId, isIndividualForBusiness]);

  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: navigateBack,
    navigateLabel: backLabel,
  });

  const hasIncome = useMemo(
    () => (incomeData?.currentIncomes?.length ?? 0) > 0 || (incomeData?.previousIncomes?.length ?? 0) > 0,
    [incomeData]
  );

  const handleAddIncome = useCallback(
    (situation?: TypeOfNodifiEnumValuesIncomeSituation, startDate?: string | null, endDate?: string | null) => {
      if ((isBusiness || isIndividualForBusiness) && structure && nodeId) {
        return navigate(
          isIndividualForBusiness
            ? paths.applications.application.individual.guarantor.roleTree.structure.node.income.person.create.href(
                application,
                structure,
                nodeId,
                person
              )
            : paths.applications.application.business.entities.structure.node.income.person.create.href(
                application,
                structure,
                nodeId,
                person
              ),
          {
            state: { situation, startDate, endDate, isMissingIncomePeriod: !!startDate || !!endDate },
          }
        );
      }

      navigate(paths.applications.application.individual.income.create.href(application, person), {
        state: { situation, startDate, endDate, isMissingIncomePeriod: !!startDate || !!endDate },
      });
    },
    [isBusiness, isIndividualForBusiness, structure, nodeId, navigate, application, person]
  );

  const handleEditIncome = useCallback(
    (incomeId: string) => {
      if ((isBusiness || isIndividualForBusiness) && structure && nodeId) {
        return navigate(
          isIndividualForBusiness
            ? paths.applications.application.individual.guarantor.roleTree.structure.node.income.person.edit.href(
                application,
                structure,
                nodeId,
                person,
                incomeId
              )
            : paths.applications.application.business.entities.structure.node.income.person.edit.href(
                application,
                structure,
                nodeId,
                person,
                incomeId
              )
        );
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
    [isBusiness, isIndividualForBusiness, structure, nodeId, navigate, application, person]
  );

  return (
    <PageContainer disableGutters={false} size={'lg'}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />}
          title={'Income & Employment History'}
          subtitle={incomeData?.name}
        />
      </PageHeader>

      <PageContent isLoading={isFetching}>
        {hasIncome ? (
          <IncomesIndex incomeData={incomeData} onAddIncome={handleAddIncome} onEditIncome={handleEditIncome} />
        ) : (
          <IncomesEmpty onAddIncome={() => handleAddIncome()} />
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
