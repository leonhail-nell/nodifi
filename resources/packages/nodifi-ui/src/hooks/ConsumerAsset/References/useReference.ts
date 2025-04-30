import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { ReferenceEditorSchemaType } from '../../../schemas';
import { referenceKindFrom } from '../../../utils';

const transformResponse = (
  data: App.ApplicationForms.References.Data.Responses.ReferenceData
): ReferenceEditorSchemaType => ({
  kindId: referenceKindFrom(data.kind?.id),
  relationship: data.relationship,
  businessName: data.businessName,
  name: data.name,
  phone: data.phone,
  email: data.email,
  address: data.address,
});

export const useReference = (application?: string, reference?: string) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'references', reference],
    queryFn: () =>
      clientApi.get<App.ApplicationForms.References.Data.Responses.ReferenceData, ReferenceEditorSchemaType>(
        `applications/${application}/forms/references/${reference}`
      ),
    enabled: !!application && !!reference,
    select: transformResponse,
  });
};
