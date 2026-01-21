import DeleteOutlineRounded from '@mui/icons-material/DeleteOutlineRounded';
import { Checkbox, IconButton, Stack, Typography } from '@mui/material';
import { memo } from 'react';

export interface TodoItem {
  id: string;
  text: string;
  completed: boolean;
  createdAt: number;
}

interface TodoItemRowProps {
  item: TodoItem;
  onToggle: (id: string) => void;
  onDelete: (id: string) => void;
}

export const TodoItemRow = memo(({ item, onToggle, onDelete }: TodoItemRowProps) => (
  <Stack direction="row" alignItems="flex-start" justifyContent="space-between" sx={{ py: 1 }}>
    <Stack direction="row" alignItems="flex-start" spacing={0} sx={{ flex: 1, minWidth: 0 }}>
      <Checkbox checked={item.completed} onChange={() => onToggle(item.id)} size="small" sx={{ p: 0.5, mt: -0.25 }} />
      <Typography
        variant="body2"
        sx={{
          color: item.completed ? 'text.secondary' : 'text.primary',
          textDecoration: item.completed ? 'line-through' : 'none',
          wordBreak: 'break-word',
          pt: 0.25,
        }}
      >
        {item.text}
      </Typography>
    </Stack>
    <IconButton
      size="small"
      onClick={() => onDelete(item.id)}
      aria-label={`Delete task: ${item.text}`}
      sx={{ color: 'error', ml: 1, flexShrink: 0 }}
    >
      <DeleteOutlineRounded sx={{ fontSize: 20 }} />
    </IconButton>
  </Stack>
));

TodoItemRow.displayName = 'TodoItemRow';
