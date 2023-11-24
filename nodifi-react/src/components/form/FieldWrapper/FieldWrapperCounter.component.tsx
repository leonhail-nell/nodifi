import { Typography } from '@mui/material';

interface CounterProps {
  length: number;
  maxLength: number;
}

export const Counter = ({ length, maxLength }: CounterProps) => {
  return (
    <Typography variant="subtitle2" color={'text.secondary'}>
      {length}/{maxLength}
    </Typography>
  );
};
