import { TypeOfEnumsAbrEntityStatus, TypeOfEnumsAuState } from '@nodifi/types';

export type FilterMethod = 'State' | 'Postcode';

export type FilterEnumsAuState = TypeOfEnumsAuState | 'All';
export type FilterEnumsAbrEntityStatus = TypeOfEnumsAbrEntityStatus | 'All';

export type Filter = {
  filterMethod: {
    active: boolean;
    value: FilterMethod;
  };
  state: {
    active: boolean;
    value: FilterEnumsAuState;
  };
  status: {
    active: boolean;
    value: FilterEnumsAbrEntityStatus;
  };
  postcode: {
    active: boolean;
    value: string | number;
  };
};
