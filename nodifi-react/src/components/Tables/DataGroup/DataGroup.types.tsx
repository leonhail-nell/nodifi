import { BoxProps } from '@mui/material';

export type facetType = 'consumer' | 'commercial';

export interface FacetDetail {
  label: string;
  summary: string;
}

export interface FacetData {
  [key: string]: FacetDetail;
}

export interface Facet {
  'applicant-type': string;
  name: string | null;
  data: FacetData;
}

export type CommercialFacets = Record<string, Facet>;
export type ConsumerFacets = Record<string, Facet>;

export interface Contact {
  name: string;
  type: string;
  email: string;
  phone: string | null;
  position: string | null;
}

export interface LenderResource {
  name: string;
  logo: string;
  categories: string[];
  'applicant-types': string[];
  'loan-types': string[];
  'box-folder-id': string;
  facets: {
    [key in facetType]: CommercialFacets | ConsumerFacets;
  };
  contacts: {
    'Broker Support': Contact[];
    'Customer Support': Contact[];
    Individual: {
      [key: string]: Contact[];
    };
  };
  tags: string[];
}

export interface LenderResourceResponse {
  data: LenderResource[];
}

export interface GroupItem {
  name: string;
  logo: string;
  items: {
    [key: string]: {
      label: string;
      summary: string;
    };
  };
}

export interface DataGroupProps {
  keys: string[];
  data: GroupItem[];
  filter: React.ComponentType<DataGroupFilterType>;
}

export interface DataGroupFilterType extends BoxProps {
  hiddenItems: GroupItem[];
  updatedCallback: (item: GroupItem) => void;
}
