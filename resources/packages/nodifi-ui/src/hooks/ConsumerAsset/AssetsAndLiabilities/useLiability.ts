import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { AssetsAndLiabilitiesLiabilityFormSchemaType } from '../../../schemas';
import { ensurePersonOrBusinessKindId } from '../../../utils';

const transformResponse = (
  data: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.LiabilityFormData
): AssetsAndLiabilitiesLiabilityFormSchemaType => {
  return {
    assignedTo: data.assignedTo,
    assignedToKind: ensurePersonOrBusinessKindId(data.assignedToKind),
    kind: data.kind,
    description: data.description,
    amountOwing: data.amountOwing?.value ?? '',
    creditLimit: data.creditLimit?.value ?? '',
    amountFinanced: data.amountFinanced?.value ?? '',
    financialInstitution: data.financialInstitution,
    otherInstitution: data.otherInstitution,
    toBePaidOut: data.toBePaidOut,
    paymentAmount: data.paymentAmount?.value ?? '',
    paymentFrequency: data.paymentFrequency,
  };
};

export const useLiability = (application?: string, liability?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'assets-liabilities', 'liabilities', liability],
    queryFn: () =>
      client.get<App.ApplicationForms.AssetsAndLiabilities.Data.Responses.LiabilityFormData>(
        `applications/${application}/forms/assets-liabilities/liabilities/${liability}`
      ),
    enabled: !!application && !!liability,
    ...options,
    select: transformResponse,
  });
};
