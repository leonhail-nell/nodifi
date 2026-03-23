import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UseToggleTodoParams = {
  application: string;
  todoId: string;
  completed: boolean;
};

export const useToggleTodo = () => {
  const queryClient = useQueryClient();

  return useMutation({
    meta: { skipGlobalInvalidation: true },
    mutationFn: ({ application, todoId, completed }: UseToggleTodoParams) =>
      clientApi.patch<App.Crm.Todos.Data.Responses.TodoData, { completed: boolean }>(
        `applications/${application}/todos/${todoId}`,
        {
          completed,
        }
      ),
    onMutate: async ({ application, todoId, completed }) => {
      await queryClient.cancelQueries({ queryKey: ['applications', application, 'todos'] });

      const previousTodos = queryClient.getQueryData<App.Crm.Todos.Data.Responses.TodoData[]>([
        'applications',
        application,
        'todos',
      ]);

      queryClient.setQueryData<App.Crm.Todos.Data.Responses.TodoData[]>(['applications', application, 'todos'], (old) =>
        old?.map((todo) => (todo.id === todoId ? { ...todo, completed } : todo))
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
