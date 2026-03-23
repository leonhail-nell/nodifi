import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UseCreateTodoParams = {
  application: string;
  data: { text: string };
};

export const useCreateTodo = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: UseCreateTodoParams) =>
      clientApi.post<App.Crm.Todos.Data.Responses.TodoData, UseCreateTodoParams['data']>(
        `applications/${application}/todos`,
        data
      ),
    meta: { skipGlobalInvalidation: true },
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'todos'] });
    },
  });
};
