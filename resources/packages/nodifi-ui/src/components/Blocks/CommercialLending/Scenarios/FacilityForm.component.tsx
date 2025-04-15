import { Divider, Stack, Typography } from '@mui/material';
import { EnumsCommercialLendingFacilityType } from '@nodifi/types';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { useScenarioFacilityCalculations } from '../../../../hooks';
import { ScenarioFacilityCalculationsParams } from '../../../../hooks/CommercialLending/Scenarios/useScenarioFacilityCalculations';
import { SaveScenarioFacilitySchemaType } from '../../../../schemas';
import { FacilityExistingFinancials } from './FacilityExistingFinancials.component';
import { FacilityProposedFinancials } from './FacilityProposedFinancials.component';
import { FacilitySecurities } from './FacilitySecurities.component';
import { FacilityUseOfFunds } from './FacilityUseOfFunds.component';

interface FacilityFormProps {
  scenario: Omit<
    App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioData,
    'debtServicingBusinesses'
  >;
  lenders: App.ApplicationForms.Enquiry.Data.Responses.CommercialLenderData[];
  input: ScenarioFacilityCalculationsParams['data'];
}

export const FacilityForm = ({ scenario, lenders, input }: FacilityFormProps) => {
  const { application: applicationId, scenario: scenarioId, entity: scenarioEntityId } = useParams();
  const { watch } = useFormContext<SaveScenarioFacilitySchemaType>();

  const [type, existingAmountFinanced, proposedAmountFinanced] = watch([
    'type',
    'existing.amountFinanced',
    'proposed.amountFinanced',
  ]);

  const { data: calculations, isLoading: isCalculating } = useScenarioFacilityCalculations({
    application: applicationId,
    scenario: scenarioId,
    entity: scenarioEntityId,
    data: input,
  });

  const showUseOfFunds = useMemo(() => {
    const existingAmountFinancedFloat = parseFloat(existingAmountFinanced ?? '0');
    const proposedAmountFinancedFloat = parseFloat(proposedAmountFinanced ?? '0');

    // Always show on the 'New' page as the intent is there will always be additional funds
    if (type === EnumsCommercialLendingFacilityType.New) {
      return true;
    }

    // On other pages if there are no values set don't show
    if (proposedAmountFinancedFloat === 0 && existingAmountFinancedFloat === 0) {
      return false;
    }

    // Then when values start getting input we can calculate whether to show it or not
    return proposedAmountFinancedFloat > existingAmountFinancedFloat;
  }, [existingAmountFinanced, proposedAmountFinanced, type]);

  return (
    <Stack spacing={2}>
      {(type === EnumsCommercialLendingFacilityType.Existing ||
        type === EnumsCommercialLendingFacilityType.ExistingToBeUpdated ||
        type === EnumsCommercialLendingFacilityType.ExistingToBePaidOut) && (
        <>
          <Typography variant="h4">Existing Facility</Typography>

          <FacilityExistingFinancials lenders={lenders} calculations={calculations} isCalculating={isCalculating} />
        </>
      )}

      {(type === EnumsCommercialLendingFacilityType.New ||
        type === EnumsCommercialLendingFacilityType.ExistingToBeUpdated) && (
        <>
          <Typography variant="h4">Proposed Facility</Typography>

          <FacilityProposedFinancials lenders={lenders} calculations={calculations} isCalculating={isCalculating} />

          <Divider />

          {showUseOfFunds && (
            <>
              <Typography variant="h4">Use of Funds</Typography>

              <FacilityUseOfFunds calculations={calculations} isCalculating={isCalculating} />
            </>
          )}
        </>
      )}

      {(type === EnumsCommercialLendingFacilityType.Existing ||
        type === EnumsCommercialLendingFacilityType.New ||
        type === EnumsCommercialLendingFacilityType.ExistingToBeUpdated) && (
        <>
          <Typography variant="h2">Securities</Typography>

          <FacilitySecurities scenario={scenario} />
        </>
      )}
    </Stack>
  );
};
