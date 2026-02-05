import { Box, CircularProgress, Divider, Stack, Typography } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import { useCreateTodo, useDeleteTodo, useGetTodos, useToggleTodo, useValidatedParams } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { AddTaskSection } from './AddTaskSection.component';
import { TodoItemRow } from './TodoItemRow.component';

export const ToDoContent = () => {
  const { application } = useValidatedParams('application');
  const { addNotification } = useNotifications();
  const { data: todos, isLoading } = useGetTodos(application);
  const createTodo = useCreateTodo();
  const toggleTodo = useToggleTodo();
  const deleteTodo = useDeleteTodo();
  const [newTaskText, setNewTaskText] = useState('');

  const handleToggle = useCallback(
    (id: string) => {
      const todo = todos?.find((t) => t.id === id);
      if (!todo) return;

      toggleTodo.mutate({ application, todoId: id, completed: !todo.completed });
    },
    [application, todos, toggleTodo]
  );

  const handleDelete = useCallback(
    (id: string) => {
      deleteTodo.mutate(
        { application, todoId: id },
        {
          onError: () => addNotification({ title: 'Failed to delete task', severity: 'error' }),
        }
      );
    },
    [application, deleteTodo, addNotification]
  );

  const handleAdd = useCallback(() => {
    if (!newTaskText.trim()) return;

    createTodo.mutate(
      { application, data: { text: newTaskText.trim() } },
      {
        onError: () => addNotification({ title: 'Failed to create task', severity: 'error' }),
      }
    );
    setNewTaskText('');
  }, [newTaskText, application, createTodo, addNotification]);

  const items = useMemo(() => todos ?? [], [todos]);

  return (
    <Stack spacing={2} sx={{ height: '100%', display: 'flex', flexDirection: 'column' }}>
      <Typography variant="h6">Tasks</Typography>

      <Stack
        spacing={0}
        divider={<Divider />}
        sx={{
          flex: 1,
          overflow: 'auto',
          minHeight: 0,
        }}
      >
        {isLoading ? (
          <Stack alignItems="center" py={4}>
            <CircularProgress size={24} />
          </Stack>
        ) : items.length === 0 ? (
          <Typography variant="body2" color="text.secondary" sx={{ py: 2, textAlign: 'center' }}>
            No tasks yet. Add one below!
          </Typography>
        ) : (
          items.map((todo) => <TodoItemRow key={todo.id} item={todo} onToggle={handleToggle} onDelete={handleDelete} />)
        )}
      </Stack>

      <Box sx={{ mt: 'auto', pt: 2 }}>
        <AddTaskSection value={newTaskText} onChange={setNewTaskText} onAdd={handleAdd} />
      </Box>
    </Stack>
  );
};
