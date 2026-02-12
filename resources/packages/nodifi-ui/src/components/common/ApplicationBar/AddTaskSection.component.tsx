import AddTaskIcon from '@mui/icons-material/AddTask';
import { Button, Stack, TextField } from '@mui/material';
import { KeyboardEvent } from 'react';

interface AddTaskSectionProps {
  value: string;
  onChange: (value: string) => void;
  onAdd: () => void;
}

export const AddTaskSection = ({ value, onChange, onAdd }: AddTaskSectionProps) => {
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
        minRows={4}
        placeholder={'Add task...'}
        value={value}
        onChange={(e) => onChange(e.target.value)}
        onKeyDown={handleKeyDown}
        size={'small'}
        fullWidth
        sx={{ '& textarea': { resize: 'vertical' } }}
      />
      <Button
        onClick={onAdd}
        disabled={!value.trim()}
        variant={'light'}
        sx={{ alignSelf: 'flex-end', minWidth: 'auto', p: 1 }}
        aria-label={'Add task'}
      >
        <AddTaskIcon fontSize={'small'} color={'primary'} />
      </Button>
    </Stack>
  );
};
