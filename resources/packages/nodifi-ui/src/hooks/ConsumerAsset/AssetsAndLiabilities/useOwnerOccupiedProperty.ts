import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType } from '../../../schemas';
import { ensurePersonOrBusinessKindId } from '../../../utils';

const transformResponse = (
  data: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.OwnerOccupiedPropertyFormData
): AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType => {
  return {
    assignedTo: data.assignedTo,
    assignedToKind: ensurePersonOrBusinessKindId(data.assignedToKind),
    value: data.value.value ?? '',
    ownedOutright: data.isOwnedOutright,
    address: data.address,
    liabilities: data.liabilities.map((liability) => ({
      id: liability.id,
      amountOwing: liability.amountOwing?.value ?? '',
      amountFinanced: liability.amountFinanced?.value ?? '',
      financialInstitution: liability.financialInstitution,
      otherInstitution: liability.otherInstitution,
      toBePaidOut: liability.toBePaidOut,
      paymentAmount: liability.paymentAmount?.value ?? '',
      paymentFrequency: liability.paymentFrequency,
    })),
  };
};

export const useOwnerOccupiedProperty = (
  application?: string,
  asset?: string,
  options?: { useErrorBoundary: boolean }
) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'assets-liabilities', 'owner-occupied-properties', asset],
    queryFn: () =>
      client.get<App.ApplicationForms.AssetsAndLiabilities.Data.Responses.OwnerOccupiedPropertyFormData>(
        `applications/${application}/forms/assets-liabilities/owner-occupied-properties/${asset}`
      ),
    enabled: !!application && !!asset,
    ...options,
    select: transformResponse,
  });
};
