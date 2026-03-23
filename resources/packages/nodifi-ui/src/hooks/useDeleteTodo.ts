import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UseDeleteTodoParams = {
  application: string;
  todoId: string;
};

export const useDeleteTodo = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, todoId }: UseDeleteTodoParams) =>
      clientApi.delete(`applications/${application}/todos/${todoId}`),
    meta: { skipGlobalInvalidation: true },
    onMutate: async ({ application, todoId }) => {
      await queryClient.cancelQueries({ queryKey: ['applications', application, 'todos'] });

      const previousTodos = queryClient.getQueryData<App.Crm.Todos.Data.Responses.TodoData[]>([
        'applications',
        application,
        'todos',
      ]);

      queryClient.setQueryData<App.Crm.Todos.Data.Responses.TodoData[]>(['applications', application, 'todos'], (old) =>
        old?.filter((todo) => todo.id !== todoId)
      );

      return { previousTodos };
    },
    onError: (_, { application }, context) => {
      if (context?.previousTodos) {
        queryClient.setQueryData(['applications', application, 'todos'], context.previousTodos);
      }
    },
    onSettled: (_, __, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'todos'] });
    },
  });
};
