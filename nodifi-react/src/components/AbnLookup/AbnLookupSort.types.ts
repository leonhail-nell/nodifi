import type { Option } from '@/types';

export interface AbnLookupProps {
  value: string;
  items?: Option[];
  onChange: (value: string) => void;
}
