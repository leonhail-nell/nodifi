import type { Option } from '@/types';
import { ToggleButtonGroupProps } from '@mui/material';
export interface ToggleButtonsProps extends ToggleButtonGroupProps {
  label?: string;
  items?: Option[];
  onChanged: (value: string) => void;
}
