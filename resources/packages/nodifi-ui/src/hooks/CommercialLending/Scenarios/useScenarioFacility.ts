import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { SaveScenarioFacilitySchemaType } from '../../../schemas';

const transformResponse = (
  facility: App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioFacilityData
): SaveScenarioFacilitySchemaType => {
  return {
    type: facility.type,
    useOfFunds: facility.useOfFunds,
    securities: facility.securities.map((s) => s.id),
    existing: {
      amountFinanced: facility.existingAmountFinanced.value,
      product: facility.existingProduct,
      lender: facility.existingLender,
      term: facility.existingTerm,
      repaymentType: facility.existingRepaymentType,
      interestRate: String(facility.existingInterestRate),
      interestRateBuffer: String(facility.existingInterestRateBuffer),
      loanReference: facility.existingLoanReference,
      hasManualRepaymentsCalculation: facility.existingHasManualRepaymentsCalculation,
      manualMonthlyRepayment: facility.existingManualMonthlyRepayment.value,
      manualAnnualRepayment: facility.existingManualAnnualRepayment.value,
      manualBufferedMonthlyRepayment: facility.existingManualBufferedRepayment.value,
      manualBufferedAnnualRepayment: facility.existingManualBufferedAnnualRepayment.value,
    },
    proposed: {
      amountFinanced: facility.proposedAmountFinanced.value,
      product: facility.proposedProduct,
      lender: facility.proposedLender,
      term: facility.proposedTerm,
      repaymentType: facility.proposedRepaymentType,
      interestRate: String(facility.proposedInterestRate),
      interestRateBuffer: String(facility.proposedInterestRateBuffer),
      hasManualRepaymentsCalculation: facility.proposedHasManualRepaymentsCalculation,
      manualMonthlyRepayment: facility.proposedManualMonthlyRepayment.value,
      manualAnnualRepayment: facility.proposedManualAnnualRepayment.value,
      manualBufferedMonthlyRepayment: facility.proposedManualBufferedRepayment.value,
      manualBufferedAnnualRepayment: facility.proposedManualBufferedAnnualRepayment.value,
    },
  };
};

export const useScenarioFacility = (
  application?: string,
  scenario?: string,
  entity?: string,
  facility?: string,
  options?: { useErrorBoundary: boolean }
) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: [
      'applications',
      application,
      'forms',
      'commercial-scenarios',
      scenario,
      'commercial-scenario-entities',
      entity,
      'commercial-scenario-facilities',
      facility,
    ],
    queryFn: (): Promise<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioFacilityData> =>
      client.get(
        `applications/${application}/forms/commercial-scenarios/${scenario}/commercial-scenario-entities/${entity}/facilities/${facility}`
      ),
    select: transformResponse,
    enabled: !!application && !!scenario && !!entity && !!facility,
    ...options,
  });
};
