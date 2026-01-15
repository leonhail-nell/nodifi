import {
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  ReadOnlyBorrowingEntities,
  ReadOnlyDebtServicingRatios,
  ReadOnlySecuritiesTable,
  useAvailableScorecards,
  useDebtServicingRatios,
  UseOfFundsTable,
  usePrimaryScenario,
  useValidatedParams,
} from '@nodifi/ui';
import { useNavigate } from 'react-router';

const PrimaryScenarioDetails = () => {
  const { application } = useValidatedParams(['application']);
  const navigate = useNavigate();
  const { data: scenario, isLoading: primaryScenarioIsLoading, isError } = usePrimaryScenario(application);
  const { data: availableScorecards } = useAvailableScorecards(application);
  const { data: debtRatios } = useDebtServicingRatios({
    application,
    scenario: scenario?.id,
    data: {
      debtServicingMethod: scenario?.debtServicingMethod ?? null,
      debtServicingScorecards: scenario?.debtServicingScorecards?.map((scorecard) => scorecard.scorecardId) ?? [],
    },
  });

  if (isError) {
    navigate('../entities');
    return;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Primary Scenario'} />
      </PageHeader>
      <PageContent spacing={2} marginY={2} isLoading={primaryScenarioIsLoading}>
        <ReadOnlyBorrowingEntities
          borrowingEntities={scenario?.entities}
          totalExistingAmountFinanced={scenario?.totalExistingAmountFinanced}
          totalExistingMonthlyRepayment={scenario?.totalExistingMonthlyRepayment}
          totalProposedAmountFinanced={scenario?.totalProposedAmountFinanced}
          totalProposedMonthlyRepayment={scenario?.totalProposedMonthlyRepayment}
          totalFacilityCount={scenario?.totalFacilityCount}
        />

        <UseOfFundsTable
          totalAdditionalFunds={scenario?.totalAdditionalFunds}
          totalAmountFinanced={scenario?.totalAmountFinanced}
          sourcesOfAdditionalFunds={scenario?.sourcesOfAdditionalFunds}
        />

        <ReadOnlySecuritiesTable securities={scenario?.securities} />

        <ReadOnlyDebtServicingRatios debtRatios={debtRatios} scorecards={availableScorecards} />
      </PageContent>
    </PageContainer>
  );
};

export default PrimaryScenarioDetails;
