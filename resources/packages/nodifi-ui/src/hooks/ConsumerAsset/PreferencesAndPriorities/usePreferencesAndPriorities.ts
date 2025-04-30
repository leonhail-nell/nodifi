import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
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
  return useQuery({
    queryKey: ['applications', application, 'forms', 'preferences-and-priorities'],
    queryFn: () =>
      clientApi.get<App.ApplicationForms.PreferencesAndPriorities.Data.Responses.PreferencesAndPrioritiesData, unknown>(
        `applications/${application}/forms/preferences-and-priorities`
      ),
    select: transformPreferencesAndPrioritiesResponse,
  });
};
