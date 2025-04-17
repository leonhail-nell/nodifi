import { TypeOfNodifiEnumKindsBusiness, TypeOfNodifiEnumKindsPerson } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType } from '../../../schemas';

const transformResponse = (
  data: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.AssetFormData
): AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType => {
  return {
    assignedTo: data.assignedTo,
    assignedToKind: data.assignedToKind as Extract<
      '4-1' | '5-1',
      TypeOfNodifiEnumKindsPerson | TypeOfNodifiEnumKindsBusiness
    >,
    kind: data.kind,
    value: data.value.value ?? '',
    description: data.description,
    year: data.year,
    make: data.make,
    model: data.model,
    liability: data.liability
      ? {
          id: data.liability.id,
          kind: data.liability.kind,
          description: data.liability.description,
          amountOwing: data.liability.amountOwing?.value ?? '',
          creditLimit: data.liability.creditLimit?.value ?? '',
          amountFinanced: data.liability.amountFinanced?.value ?? '',
          financialInstitution: data.liability.financialInstitution,
          otherInstitution: data.liability.otherInstitution,
          toBePaidOut: data.liability.toBePaidOut,
          paymentAmount: data.liability?.paymentAmount?.value ?? '',
          paymentFrequency: data.liability.paymentFrequency,
        }
      : null,
  };
};

export const useAssetWithLiability = (
  application?: string,
  asset?: string,
  options?: { useErrorBoundary: boolean }
) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'assets-liabilities', 'assets', asset],
    queryFn: () =>
      client.get<App.ApplicationForms.AssetsAndLiabilities.Data.Responses.AssetFormData>(
        `applications/${application}/forms/assets-liabilities/assets/${asset}`
      ),
    enabled: !!application && !!asset,
    ...options,
    select: transformResponse,
  });
};
