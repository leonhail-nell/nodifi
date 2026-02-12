import DeleteOutlineRounded from '@mui/icons-material/DeleteOutlineRounded';
import { Checkbox, IconButton, Stack, Typography } from '@mui/material';

export interface TodoItem {
  id: string;
  text: string;
  completed: boolean;
}

interface TodoItemRowProps {
  item: TodoItem;
  onToggle: (id: string) => void;
  onDelete: (id: string) => void;
}

export const TodoItemRow = ({ item, onToggle, onDelete }: TodoItemRowProps) => (
  <Stack
    direction={'row'}
    alignItems={'center'}
    justifyContent={'space-between'}
    spacing={0.5}
    sx={{ py: 1, mr: 0.25 }}
  >
    <Stack direction={'row'} alignItems={'center'} sx={{ flex: 1, minWidth: 0 }}>
      <Checkbox checked={item.completed} onChange={() => onToggle(item.id)} />

      <Typography
        sx={{
          color: item.completed ? 'text.secondary' : 'text.primary',
          textDecoration: item.completed ? 'line-through' : 'none',
          wordBreak: 'break-word',
        }}
      >
        {item.text}
      </Typography>
    </Stack>
    <IconButton color={'error'} onClick={() => onDelete(item.id)} aria-label={`Delete task: ${item.text}`}>
      <DeleteOutlineRounded sx={{ fontSize: 20 }} />
    </IconButton>
  </Stack>
);
