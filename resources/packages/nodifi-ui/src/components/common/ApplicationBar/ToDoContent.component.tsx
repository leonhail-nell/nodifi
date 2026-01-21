import { Box, Divider, Stack, Typography } from '@mui/material';
import { useCallback, useState } from 'react';
import { AddTaskSection } from './AddTaskSection.component';
import { TodoItem, TodoItemRow } from './TodoItemRow.component';

// Mock data matching Figma design - sorted newest first
const mockTodos: TodoItem[] = [
  {
    id: '1',
    text: 'Reply to Greg about the project deadline extension.',
    completed: true,
    createdAt: Date.now() - 1000,
  },
  {
    id: '2',
    text: 'Pick up dry cleaning before 6 PM.',
    completed: false,
    createdAt: Date.now() - 2000,
  },
  {
    id: '3',
    text: 'Draft and finalize the project proposal for the "Evergreen" account by the end of the day.',
    completed: false,
    createdAt: Date.now() - 3000,
  },
  {
    id: '4',
    text: 'Renew the domain for the company blog.',
    completed: false,
    createdAt: Date.now() - 4000,
  },
  {
    id: '5',
    text: 'Schedule a meeting with the design team for next week.',
    completed: true,
    createdAt: Date.now() - 5000,
  },
  {
    id: '6',
    text: 'Send feedback on the latest product prototype.',
    completed: false,
    createdAt: Date.now() - 6000,
  },
  {
    id: '7',
    text: 'Research potential competitors for the new product launch.',
    completed: true,
    createdAt: Date.now() - 7000,
  },
  {
    id: '8',
    text: 'Prepare a presentation for the upcoming client pitch.',
    completed: false,
    createdAt: Date.now() - 8000,
  },
  {
    id: '9',
    text: 'Update the team on the recent marketing strategy changes.',
    completed: false,
    createdAt: Date.now() - 9000,
  },
];

export const ToDoContent = () => {
  const [todos, setTodos] = useState<TodoItem[]>(mockTodos);
  const [newTaskText, setNewTaskText] = useState('');

  const handleToggle = useCallback((id: string) => {
    setTodos((prev) => prev.map((todo) => (todo.id === id ? { ...todo, completed: !todo.completed } : todo)));
    // TODO: API mutation when backend is ready
  }, []);

  const handleDelete = useCallback((id: string) => {
    setTodos((prev) => prev.filter((todo) => todo.id !== id));
    // TODO: API mutation when backend is ready
  }, []);

  const handleAdd = useCallback(() => {
    if (!newTaskText.trim()) return;

    const newTodo: TodoItem = {
      id: `todo-${Date.now()}`,
      text: newTaskText.trim(),
      completed: false,
      createdAt: Date.now(),
    };

    setTodos((prev) => [newTodo, ...prev]);
    setNewTaskText('');
    // TODO: API mutation when backend is ready
  }, [newTaskText]);

  // TODO: Remove client-side sorting once backend returns data pre-sorted
  // Sort by createdAt descending (newest first)
  const sortedTodos = [...todos].sort((a, b) => b.createdAt - a.createdAt);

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
        {sortedTodos.map((todo) => (
          <TodoItemRow key={todo.id} item={todo} onToggle={handleToggle} onDelete={handleDelete} />
        ))}
        {sortedTodos.length === 0 && (
          <Typography variant="body2" color="text.secondary" sx={{ py: 2, textAlign: 'center' }}>
            No tasks yet. Add one below!
          </Typography>
        )}
      </Stack>

      <Box sx={{ mt: 'auto', pt: 2 }}>
        <AddTaskSection value={newTaskText} onChange={setNewTaskText} onAdd={handleAdd} />
      </Box>
    </Stack>
  );
};
