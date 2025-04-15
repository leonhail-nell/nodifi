import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { EditPreferencesAndPrioritiesFormSchemaType } from '../../../schemas';

const transformPreferencesAndPrioritiesResponse = (
  data: App.ApplicationForms.PreferencesAndPriorities.Data.Responses.PreferencesAndPrioritiesData
): EditPreferencesAndPrioritiesFormSchemaType => {
  return {
    initialPreferences: {
      preferredLoanAmount: data.preferences.preferredLoanAmount?.value ?? '',
      preferredBalloon: data.preferences.preferredBalloon?.value ?? '',
      personalLoanReason: data.preferences.personalLoanReason,
      preferredTerm: data.preferences.preferredTerm
        ? String(data.preferences.preferredTerm)
        : data.preferences.preferredTerm,
      preferredSettlement: data.preferences.preferredSettlement,
      preferredPayment: data.preferences.preferredPayment?.value ?? '',
      preferredFrequency: data.preferences.preferredFrequency,
      additionalPayments: data.preferences.additionalPayments,
      preferredLender: data.preferences.preferredLender,
      lenderReason: data.preferences.lenderReason,
    },
    customerPriorities: data.priorities,
  };
};

export const usePreferencesAndPriorities = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'preferences-and-priorities'],
    queryFn: () =>
      client.get<App.ApplicationForms.PreferencesAndPriorities.Data.Responses.PreferencesAndPrioritiesData, unknown>(
        `applications/${application}/forms/preferences-and-priorities`
      ),
    select: transformPreferencesAndPrioritiesResponse,
  });
};
