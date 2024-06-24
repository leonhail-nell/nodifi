import { Filter } from '@/types';

export interface ActiveFilterProps {
  data: Filter;
  onChange: (data: Filter) => void;
  onClear: () => void;
}
