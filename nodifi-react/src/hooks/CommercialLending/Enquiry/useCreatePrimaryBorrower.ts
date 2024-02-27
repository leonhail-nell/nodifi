import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';

export interface CreatePrimaryBorrowerRequest {
  id?: string;
  entityType: string;
  abn?: string;
  acn?: string;
  legalEntityName: string;
  businessName?: string;
  industry?: string;
  placeId?: string;
  streetNumber?: string;
  streetName: string;
  streetType: string;
  suburb: string;
  state: string;
  postcode: string;
  fullAddress?: string;
  website: string;
  abnRegistrationDate: Date | null;
  gstRegistrationDate: Date | null;
  businessNotes?: string;
}

// TODO: WIP based on createQuote Approach - Leaving for start once integration ready
export const useCreatePrimaryBorrower = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['createPrimaryBorrower'],
    mutationFn: async (data: CreatePrimaryBorrowerRequest) =>
      client.post<App.Data.Applications.BusinessData, CreatePrimaryBorrowerRequest>(`primaryBorrower`, data),
  });
};
