import AddIcon from '@mui/icons-material/Add';
import { Button, Stack, TextField } from '@mui/material';
import { KeyboardEvent, memo } from 'react';

interface AddTaskSectionProps {
  value: string;
  onChange: (value: string) => void;
  onAdd: () => void;
}

export const AddTaskSection = memo(({ value, onChange, onAdd }: AddTaskSectionProps) => {
  const handleKeyDown = (e: KeyboardEvent<HTMLDivElement>) => {
    if (e.key === 'Enter' && !e.shiftKey && value.trim()) {
      e.preventDefault();
      onAdd();
    }
  };

  return (
    <Stack spacing={1}>
      <TextField
        multiline
        minRows={2}
        maxRows={4}
        placeholder="Add task.."
        value={value}
        onChange={(e) => onChange(e.target.value)}
        onKeyDown={handleKeyDown}
        size="small"
        fullWidth
      />
      <Button
        onClick={onAdd}
        disabled={!value.trim()}
        variant="contained"
        size="small"
        sx={{ alignSelf: 'flex-end', minWidth: 'auto', p: 0.5 }}
        aria-label="Add task"
      >
        <AddIcon fontSize="small" />
      </Button>
    </Stack>
  );
});

AddTaskSection.displayName = 'AddTaskSection';
