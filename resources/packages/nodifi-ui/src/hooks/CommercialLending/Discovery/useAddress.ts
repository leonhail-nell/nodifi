import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { EditAddressDrawerSchemaType } from '../../../schemas';
import { QueryKeys } from '../../../utils';

const transformResponse = (
  data: App.ApplicationForms.People.Data.Responses.OccupancyData
): EditAddressDrawerSchemaType & { id: string | null } => {
  return {
    id: data.id,
    type: data.type,
    situation: data.situation,
    address: data.address
      ? data.address
      : {
          streetName: '',
          streetType: '',
          suburb: null,
          state: null,
          postcode: '',
          fullAddress: '',
        },
    startDate: data.startDate ? new Date(data.startDate) : null,
    endDate: data.endDate ? new Date(data.endDate) : null,
    expenseDetails: data.expenseDetails
      ? {
          paymentAmount: data.expenseDetails.paymentAmount.value,
          paymentFrequency: data.expenseDetails.paymentFrequency,
        }
      : { paymentAmount: '', paymentFrequency: '' },
    assetDetails: data.assetDetails ? { assetValue: data.assetDetails.assetValue.value } : { assetValue: '' },
    liabilityDetails: data.liabilityDetails
      ? {
          financialInstitution: data.liabilityDetails.financialInstitution,
          otherInstitution: data.liabilityDetails.otherInstitution,
          amountOwing: data.liabilityDetails.amountOwing.value,
          amountFinanced: data.liabilityDetails.amountFinanced.value,
        }
      : {
          financialInstitution: null,
          otherInstitution: '',
          amountOwing: '',
          amountFinanced: '',
        },
  };
};

export const useAddress = (application?: string, occupancy?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: QueryKeys.applications.forms.people.address(application ?? '', occupancy ?? ''),
    queryFn: (): Promise<App.ApplicationForms.People.Data.Responses.OccupancyData> =>
      client.get(`applications/${application}/forms/people/addresses/${occupancy}`),
    enabled: !!application && !!occupancy,
    select: (data) => transformResponse(data),
  });
};
