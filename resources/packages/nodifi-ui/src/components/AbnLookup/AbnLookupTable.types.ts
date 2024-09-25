import { ParseNameSearchResultsInterface } from '@/utils';
export interface AbnLookupTableProps {
  nameResults: ParseNameSearchResultsInterface[];
  onSelect: (value: string) => void;
  isLoading?: boolean;
  selected?: string;
}
