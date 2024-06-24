import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useDeleteKeyContact = (application?: string) => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (id?: string) => client.delete(`applications/${application}/forms/enquiry/key-contacts/${id}`),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['getEnquiry'] });
      queryClient.invalidateQueries({ queryKey: ['useEnquiryPeople'] });
    },
  });
};
