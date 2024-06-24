import { ParseNameSearchResultsInterface } from '@/utils';
export interface AbnLookupTableProps {
  nameResults: ParseNameSearchResultsInterface[];
  onSelect: (value: string) => void;
  selected?: string;
}
