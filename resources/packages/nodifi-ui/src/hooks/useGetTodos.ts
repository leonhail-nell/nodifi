import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetTodos = (application?: string) => {
  return useQuery<App.Crm.Todos.Data.Responses.TodoData[]>({
    queryKey: ['applications', application, 'todos'],
    queryFn: () => clientApi.get(`applications/${application}/todos`),
    enabled: !!application,
  });
};
