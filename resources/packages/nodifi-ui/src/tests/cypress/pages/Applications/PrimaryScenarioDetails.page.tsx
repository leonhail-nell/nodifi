import { useNavigate, useParams } from 'react-router-dom';
import {
  PageContainer,
  PageContent,
  ReadOnlyBorrowingEntities,
  ReadOnlyDebtServicingRatios,
  ReadOnlySecuritiesTable,
  UseOfFundsTable,
} from '../../../../components';
import { useAvailableScorecards, useDebtServicingRatios, usePrimaryScenario } from '../../../../hooks';

export const PrimaryScenarioDetails = () => {
  const { application } = useParams();
  const navigate = useNavigate();
  const { data: scenario, isLoading: primaryScenarioIsLoading, isError } = usePrimaryScenario(application);
  const { data: availableScorecards } = useAvailableScorecards(application, scenario?.id);
  const { data: debtRatios } = useDebtServicingRatios({
    application,
    scenario: scenario?.id,
    data: {
      debtServicingMethod: scenario?.debtServicingMethod ?? null,
      debtServicingBusinesses: scenario?.debtServicingBusinesses?.map((business) => business.id) ?? [],
    },
  });

  if (isError) {
    navigate('../entities');
    return;
  }

  return (
    <PageContainer>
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
