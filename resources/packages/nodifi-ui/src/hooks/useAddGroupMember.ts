import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type AddBusinessParams = {
  group?: string;
  data: {
    individualIds?: string[];
  };
};

export const useAddGroupMember = () => {
  return useMutation({
    mutationFn: ({ group, data }: AddBusinessParams) => clientApi.post(`groups/${group}/members`, data),
  });
};
