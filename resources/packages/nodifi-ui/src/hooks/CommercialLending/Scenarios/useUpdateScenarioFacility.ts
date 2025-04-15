import { EnumsCommercialLendingProduct, EnumsCommercialLendingRepaymentType } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { SaveScenarioFacilitySchemaType } from '../../../schemas';
import { CreateScenarioFacilityParams } from './useCreateScenarioFacility';

const transformRequest = (form: SaveScenarioFacilitySchemaType): CreateScenarioFacilityParams['data'] => ({
  type: form.type,
  useOfFunds: form.useOfFunds ?? '',
  securities: form.securities ?? [],
  existing: {
    amountFinanced: form.existing.amountFinanced ?? '0',
    product: form.existing.product ?? EnumsCommercialLendingProduct.Other,
    lender: form.existing.lender ?? '',
    term: form.existing.term ?? 60,
    repaymentType: form.existing.repaymentType ?? EnumsCommercialLendingRepaymentType.PrincipalAndInterest,
    interestRate: form.existing.interestRate ?? '0',
    interestRateBuffer: form.existing.interestRateBuffer ?? '0',
    loanReference: form.existing.loanReference ?? '',
    hasManualRepaymentsCalculation: form.existing.hasManualRepaymentsCalculation,
    manualMonthlyRepayment: form.existing.manualMonthlyRepayment ?? '0',
    manualAnnualRepayment: form.existing.manualAnnualRepayment ?? '0',
    manualBufferedMonthlyRepayment: form.existing.manualBufferedMonthlyRepayment ?? '0',
    manualBufferedAnnualRepayment: form.existing.manualBufferedAnnualRepayment ?? '0',
  },
  proposed: {
    amountFinanced: form.proposed.amountFinanced ?? '0',
    product: form.proposed.product ?? EnumsCommercialLendingProduct.Other,
    lender: form.proposed.lender ?? '',
    term: form.proposed.term ?? 60,
    repaymentType: form.proposed.repaymentType ?? EnumsCommercialLendingRepaymentType.PrincipalAndInterest,
    interestRate: form.proposed.interestRate ?? '0',
    interestRateBuffer: form.proposed.interestRateBuffer ?? '0',
    hasManualRepaymentsCalculation: form.proposed.hasManualRepaymentsCalculation,
    manualMonthlyRepayment: form.proposed.manualMonthlyRepayment ?? '0',
    manualAnnualRepayment: form.proposed.manualAnnualRepayment ?? '0',
    manualBufferedMonthlyRepayment: form.proposed.manualBufferedMonthlyRepayment ?? '0',
    manualBufferedAnnualRepayment: form.proposed.manualBufferedAnnualRepayment ?? '0',
  },
});

export interface UpdateScenarioFacilityParams extends CreateScenarioFacilityParams {
  scenarioFacility?: string;
}

export const useUpdateScenarioFacility = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useUpdateScenarioFacility'],
    mutationFn: ({ application, scenario, scenarioEntity, scenarioFacility, data }: UpdateScenarioFacilityParams) =>
      client.patch(
        `applications/${application}/forms/commercial-scenarios/${scenario}/commercial-scenario-entities/${scenarioEntity}/facilities/${scenarioFacility}`,
        transformRequest(data)
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'forms', 'commercial-scenarios'],
      });
    },
  });
};
