import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { AssetsAndLiabilitiesPropertyInvestmentFormSchemaType } from '../../../schemas';
import { ensurePersonOrBusinessKindId } from '../../../utils';

const transformResponse = (
  data: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.InvestmentPropertyFormData
): AssetsAndLiabilitiesPropertyInvestmentFormSchemaType => {
  return {
    assignedTo: data.assignedTo,
    assignedToKind: ensurePersonOrBusinessKindId(data.assignedToKind),
    value: data.value.value ?? '',
    address: data.address,
    liabilities: data.liabilities.map((liability) => ({
      id: liability.id,
      kind: liability.kind,
      amountOwing: liability.amountOwing?.value ?? '',
      amountFinanced: liability.amountFinanced?.value ?? '',
      financialInstitution: liability.financialInstitution,
      otherInstitution: liability.otherInstitution,
      toBePaidOut: liability.toBePaidOut,
      paymentAmount: liability.paymentAmount?.value ?? '',
      paymentFrequency: liability.paymentFrequency,
    })),
    income: !data.income
      ? null
      : {
          start: data.income?.start ? new Date(data.income.start) : null,
          amount: data.income?.amount?.value ?? '',
          frequency: data.income?.frequency ?? '',
          split: {
            splitRentalIncome: data.income?.split.splitRentalIncome ?? false,
            primary: {
              amount: data.income?.split.primaryPerson.amount?.value ?? '',
              percentage: String(data.income?.split.primaryPerson.percentage),
            },
          },
        },
  };
};

export const useInvestmentProperty = (
  application?: string,
  asset?: string,
  options?: { useErrorBoundary: boolean }
) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'assets-liabilities', 'investment-properties', asset],
    queryFn: () =>
      client.get<App.ApplicationForms.AssetsAndLiabilities.Data.Responses.InvestmentPropertyFormData>(
        `applications/${application}/forms/assets-liabilities/investment-properties/${asset}`
      ),
    enabled: !!application && !!asset,
    ...options,
    select: transformResponse,
  });
};
