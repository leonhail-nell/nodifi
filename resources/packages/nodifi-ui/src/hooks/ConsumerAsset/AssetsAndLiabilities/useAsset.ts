import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { AssetsAndLiabilitiesAssetFormSchemaType } from '../../../schemas';
import { ensurePersonOrBusinessKindId } from '../../../utils';

const transformResponse = (
  data: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.AssetFormData
): AssetsAndLiabilitiesAssetFormSchemaType => {
  return {
    assignedTo: data.assignedTo,
    assignedToKind: ensurePersonOrBusinessKindId(data.assignedToKind),
    kind: data.kind,
    value: data.value.value ?? '',
    financialInstitution: data.financialInstitution,
    otherInstitution: data.otherInstitution,
    description: data.description,
  };
};

export const useAsset = (application?: string, asset?: string, options?: { useErrorBoundary: boolean }) => {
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
